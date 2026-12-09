<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Grade;
use App\Models\ReregistrationFeeConfig;
use App\Models\StudentCategory;
use App\Models\StudentRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashPaymentRecapTest extends TestCase
{
    use RefreshDatabase;

    private AcademicYear $year;
    private Grade $grade;
    private Grade $otherGrade;
    private Campus $campus;
    private StudentCategory $category;
    private User $superAdmin;
    private User $gradeAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->year = AcademicYear::create([
            'name' => '2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $this->grade = Grade::create([
            'code' => 'SD',
            'name' => 'SD Islam Al-Azhar Cairo',
            'sort_order' => 1,
        ]);

        $this->otherGrade = Grade::create([
            'code' => 'SMP',
            'name' => 'SMP Islam Al-Azhar Cairo',
            'sort_order' => 2,
        ]);

        $this->campus = Campus::create([
            'name' => 'Kampus Sudirman',
            'address' => 'Jl. Jendral Sudirman',
        ]);

        $this->category = StudentCategory::create([
            'name' => 'Umum',
        ]);

        $this->superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@alazhar.test',
            'username' => 'superadmin',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
        ]);

        $this->gradeAdmin = User::create([
            'name' => 'Admin SD',
            'email' => 'adminsd@alazhar.test',
            'username' => 'adminsd',
            'password' => bcrypt('password'),
            'role' => 'admin_grade',
        ]);
        $this->gradeAdmin->grades()->attach($this->grade->id);
    }

    private function createRegistration(array $overrides = []): StudentRegistration
    {
        static $counter = 1;
        $num = str_pad((string) $counter++, 4, '0', STR_PAD_LEFT);

        return StudentRegistration::create(array_merge([
            'registration_number' => 'SD26-1-' . $num,
            'academic_year_id' => $this->year->id,
            'grade_id' => $this->grade->id,
            'campus_id' => $this->campus->id,
            'student_category_id' => $this->category->id,
            'full_name' => 'Calon Murid ' . $num,
            'normalized_name' => 'calon murid ' . $num,
            'nickname' => 'Murid',
            'gender' => 'L',
            'birth_place' => 'Palembang',
            'birth_date' => '2018-05-10',
            'family_status' => 'Anak Kandung',
            'child_order' => 1,
            'address' => 'Jl. Merdeka',
            'phone' => '81234567890',
            'father_name' => 'Ayah',
            'mother_name' => 'Ibu',
            'grandfather_name' => 'Kakek',
            'status' => 'Terdaftar',
            'age_reference_date' => '2026-07-01',
            'age_years' => 8,
            'age_months' => 1,
            'age_days' => 21,
            'verification_token' => 'token-pay-' . $num,
        ], $overrides));
    }

    public function test_admin_can_mark_cash_payment_paid_and_unpaid(): void
    {
        $reg = $this->createRegistration();

        $this->actingAs($this->gradeAdmin)
            ->get(route('admin.registrations.show', $reg))
            ->assertOk()
            ->assertSee('btn-mark-paid');

        $this->actingAs($this->gradeAdmin)
            ->post(route('admin.registrations.payment', $reg), [
                'action' => 'mark_paid',
                'payment_amount' => 300000,
                'payment_note' => 'Tunai di loket panitia',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $reg->refresh();
        $this->assertSame('Lunas', $reg->payment_status);
        $this->assertSame(300000, $reg->payment_amount);
        $this->assertSame('Cash', $reg->payment_method);
        $this->assertNotNull($reg->paid_at);
        $this->assertSame($this->gradeAdmin->id, $reg->paid_by);
        $this->assertSame('Tunai di loket panitia', $reg->payment_note);

        // Revert to unpaid
        $this->actingAs($this->gradeAdmin)
            ->post(route('admin.registrations.payment', $reg), [
                'action' => 'mark_unpaid',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $reg->refresh();
        $this->assertSame('Belum Bayar', $reg->payment_status);
        $this->assertNull($reg->paid_at);
        $this->assertNull($reg->paid_by);
    }

    public function test_payment_recap_respects_grade_scope_and_exports_xlsx(): void
    {
        $sdPaid = $this->createRegistration([
            'full_name' => 'Siswa SD Lunas',
            'payment_status' => 'Lunas',
            'payment_amount' => 300000,
            'payment_method' => 'Cash',
            'paid_at' => now(),
            'paid_by' => $this->gradeAdmin->id,
        ]);
        $sdUnpaid = $this->createRegistration([
            'full_name' => 'Siswa SD Belum',
            'payment_status' => 'Belum Bayar',
        ]);
        $smpPaid = $this->createRegistration([
            'registration_number' => 'SMP26-1-0001',
            'grade_id' => $this->otherGrade->id,
            'full_name' => 'Siswa SMP Lunas',
            'payment_status' => 'Lunas',
            'payment_amount' => 300000,
            'payment_method' => 'Cash',
            'paid_at' => now(),
            'paid_by' => $this->superAdmin->id,
        ]);

        // Grade admin only sees SD records
        $this->actingAs($this->gradeAdmin)
            ->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('Siswa SD Lunas')
            ->assertSee('Siswa SD Belum')
            ->assertDontSee('Siswa SMP Lunas')
            ->assertSee('Rp 300.000');

        // Grade admin cannot mark payment for SMP
        $this->actingAs($this->gradeAdmin)
            ->post(route('admin.registrations.payment', $smpPaid), [
                'action' => 'mark_unpaid',
            ])
            ->assertForbidden();

        // Super admin sees all & can export Excel
        $this->actingAs($this->superAdmin)
            ->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('Siswa SD Lunas')
            ->assertSee('Siswa SMP Lunas')
            ->assertSee('Rp 600.000');

        $exportResp = $this->actingAs($this->superAdmin)
            ->get(route('admin.payments.export'));

        $exportResp->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $exportResp->headers->get('Content-Type')
        );
    }

    public function test_reregistration_fee_config_and_stage_2_transfer_payment_workflow(): void
    {
        // Only super_admin can manage reregistration bank/fee configs
        $this->actingAs($this->gradeAdmin)
            ->post(route('admin.payments.configs.save'), [
                'grade_id' => $this->grade->id,
                'campus_id' => $this->campus->id,
                'bank_name' => 'BSI',
                'account_number' => '7123456789',
                'account_holder' => 'Yayasan Al-Azhar Cairo',
                'amount' => 15000000,
            ])
            ->assertForbidden();

        $this->actingAs($this->superAdmin)
            ->post(route('admin.payments.configs.save'), [
                'grade_id' => $this->grade->id,
                'campus_id' => $this->campus->id,
                'bank_name' => 'BSI',
                'account_number' => '7123456789',
                'account_holder' => 'Yayasan Al-Azhar Cairo',
                'amount' => 15000000,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $resolved = ReregistrationFeeConfig::resolveFor($this->grade->id, $this->campus->id);
        $this->assertNotNull($resolved);
        $this->assertSame(15000000, $resolved->amount);

        $reg = $this->createRegistration([
            'status' => 'Diterima',
            'payment_status' => 'Lunas',
            'payment_amount' => 300000,
            'payment_method' => 'Cash',
            'paid_at' => now(),
            'paid_by' => $this->gradeAdmin->id,
        ]);

        // Detail page pre-fills resolved config
        $this->actingAs($this->gradeAdmin)
            ->get(route('admin.registrations.show', $reg))
            ->assertOk()
            ->assertSee('7123456789')
            ->assertSee('15000000');

        // Mark stage 2 reregistration paid
        $this->actingAs($this->gradeAdmin)
            ->post(route('admin.registrations.rereg-payment', $reg), [
                'action' => 'mark_paid',
                'rereg_payment_amount' => 15000000,
                'rereg_bank_name' => 'BSI',
                'rereg_account_number' => '7123456789',
                'rereg_payment_note' => 'Mutasi BSI verified',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $reg->refresh();
        $this->assertSame('Lunas', $reg->rereg_payment_status);
        $this->assertSame(15000000, $reg->rereg_payment_amount);
        $this->assertSame('Transfer Bank', $reg->rereg_payment_method);
        $this->assertSame('BSI', $reg->rereg_bank_name);
        $this->assertNotNull($reg->rereg_paid_at);

        // Recap page displays Stage 1, Stage 2, and Grand Total
        $this->actingAs($this->superAdmin)
            ->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('Rp 300.000')
            ->assertSee('Rp 15.000.000')
            ->assertSee('Rp 15.300.000');

        // Revert stage 2
        $this->actingAs($this->gradeAdmin)
            ->post(route('admin.registrations.rereg-payment', $reg), [
                'action' => 'mark_unpaid',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('Belum Bayar', $reg->fresh()->rereg_payment_status);
    }
}
