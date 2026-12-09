<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Grade;
use App\Models\GradeAgeRule;
use App\Models\InformationSetting;
use App\Models\Student;
use App\Models\StudentCategory;
use App\Models\StudentRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ObservationResultAndAlumniTest extends TestCase
{
    use RefreshDatabase;

    private AcademicYear $year;
    private Grade $tkbGrade;
    private Grade $sdGrade;
    private Campus $campus;
    private StudentCategory $category;
    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->year = AcademicYear::create([
            'name' => '2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $this->tkbGrade = Grade::create([
            'code' => 'TK-B',
            'name' => 'TK-B Islam Al-Azhar Cairo',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->sdGrade = Grade::create([
            'code' => 'SD',
            'name' => 'SD Islam Al-Azhar Cairo',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        GradeAgeRule::create([
            'grade_id' => $this->sdGrade->id,
            'min_years' => 5,
            'min_months' => 6,
            'reference_month' => 7,
            'reference_day' => 1,
        ]);

        $this->campus = Campus::create([
            'name' => 'Kampus Sudirman',
            'address' => 'Jl. Jendral Sudirman',
            'is_active' => true,
        ]);

        $this->category = StudentCategory::create([
            'name' => 'Umum',
            'is_active' => true,
        ]);

        $this->superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@alazhar.test',
            'username' => 'superadmin',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
        ]);
    }

    public function test_sk_hasil_observasi_pdf_and_principal_signature_settings(): void
    {
        $this->actingAs($this->superAdmin)
            ->post(route('admin.information.save'), [
                'principal_name' => 'Dr. H. Ahmad Fauzi, M.Pd.',
                'principal_nip' => 'NIY. 198001012005011001',
            ])
            ->assertRedirect();

        $this->assertSame('Dr. H. Ahmad Fauzi, M.Pd.', InformationSetting::get('principal_name'));
        $this->assertSame('NIY. 198001012005011001', InformationSetting::get('principal_nip'));

        $reg = StudentRegistration::create([
            'registration_number' => 'SD26-1-0001',
            'academic_year_id' => $this->year->id,
            'grade_id' => $this->sdGrade->id,
            'campus_id' => $this->campus->id,
            'student_category_id' => $this->category->id,
            'full_name' => 'Aisyah Putri',
            'normalized_name' => 'aisyah putri',
            'nickname' => 'Aisyah',
            'gender' => 'P',
            'birth_place' => 'Palembang',
            'birth_date' => '2019-06-01',
            'family_status' => 'Anak Kandung',
            'child_order' => 1,
            'address' => 'Jl. Merdeka',
            'phone' => '81234567890',
            'father_name' => 'Budi',
            'mother_name' => 'Siti',
            'grandfather_name' => 'Ahmad',
            'status' => 'Diterima',
            'observation_result' => 'Lulus',
            'observation_date' => '2026-11-15',
            'age_reference_date' => '2026-07-01',
            'age_years' => 7,
            'age_months' => 1,
            'age_days' => 0,
            'verification_token' => 'token-sk-hasil-1',
        ]);

        // Unverified public session cannot download SK directly
        $this->get(route('registration.observation-result-pdf', $reg->registration_number))
            ->assertRedirect(route('registration.check', ['number' => $reg->registration_number]));

        // Verified public session cannot download before admin uploads SK scan
        $verifiedSession = ["verified_registration_{$reg->registration_number}" => now()->addHours(2)->timestamp];
        $this->withSession($verifiedSession)
            ->get(route('registration.result', $reg->registration_number))
            ->assertOk()
            ->assertDontSee('btn-download-observation-result');

        $this->withSession($verifiedSession)
            ->get(route('registration.observation-result-pdf', $reg->registration_number))
            ->assertRedirect(route('registration.result', $reg->registration_number));

        // Admin uploads scanned SK PDF
        Storage::fake('local');
        $fakePdf = UploadedFile::fake()->create('sk-hasil-observasi.pdf', 150, 'application/pdf');
        $this->actingAs($this->superAdmin)
            ->post(route('admin.registrations.observation-result-file.upload', $reg), [
                'sk_file' => $fakePdf,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $reg->refresh();
        $this->assertNotNull($reg->observation_result_file);
        Storage::disk('local')->assertExists($reg->observation_result_file);

        // Verified public session now sees button and downloads uploaded SK
        $this->withSession($verifiedSession)
            ->get(route('registration.result', $reg->registration_number))
            ->assertOk()
            ->assertSee('btn-download-observation-result');

        $pdfResp = $this->withSession($verifiedSession)
            ->get(route('registration.observation-result-pdf', $reg->registration_number));
        $pdfResp->assertOk();

        // Admin can also view button and download uploaded SK
        $this->actingAs($this->superAdmin)
            ->get(route('admin.registrations.show', $reg))
            ->assertOk()
            ->assertSee('btn-admin-sk-hasil');

        $adminPdf = $this->actingAs($this->superAdmin)
            ->get(route('admin.registrations.observation-result-letter', $reg));
        $adminPdf->assertOk();

        // Admin deletes uploaded SK
        $this->actingAs($this->superAdmin)
            ->delete(route('admin.registrations.observation-result-file.destroy', $reg))
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertNull($reg->fresh()->observation_result_file);
    }

    public function test_jalur_alumni_pulls_porsis_data_and_sets_layak_observasi(): void
    {
        $student = Student::create([
            'student_number' => 'TKB-2025-001',
            'academic_year_id' => $this->year->id,
            'grade_id' => $this->tkbGrade->id,
            'campus_id' => $this->campus->id,
            'full_name' => 'Muhammad Rayyan',
            'nickname' => 'Rayyan',
            'gender' => 'L',
            'birth_place' => 'Palembang',
            'birth_date' => '2019-05-10',
            'child_order' => 1,
            'address' => 'Jl. Sukarela KM 7',
            'phone' => '081234567890',
            'father_name' => 'Hendra',
            'mother_name' => 'Rina',
            'grandfather_name' => 'H. Yusuf',
            'father_phone' => '081200001111',
            'mother_phone' => '081200002222',
            'status' => 'Aktif',
        ]);

        // Public registration form links to alumni path
        $this->get(route('registration.create'))
            ->assertOk()
            ->assertSee('btn-go-alumni');

        // Wrong NIS fails lookup
        $this->post(route('registration.alumni.lookup'), [
            'nis' => 'TIDAK-ADA',
            'birth_date' => '2019-05-10',
        ])->assertSessionHasErrors('nis');

        // Valid NIS + birth_date displays pulled student data
        $this->post(route('registration.alumni.lookup'), [
            'nis' => 'TKB-2025-001',
            'birth_date' => '2019-05-10',
        ])->assertOk()->assertSee('Muhammad Rayyan');

        // Submit alumni registration
        $storeResp = $this->post(route('registration.alumni.store'), [
            'student_id' => $student->id,
            'nis' => $student->student_number,
            'birth_date' => '2019-05-10',
            'academic_year_id' => $this->year->id,
            'grade_id' => $this->sdGrade->id,
            'campus_id' => $this->campus->id,
            'agreement' => '1',
        ]);

        $reg = StudentRegistration::first();
        $this->assertNotNull($reg);
        $storeResp->assertRedirect(route('registration.result', $reg->registration_number));

        $this->assertTrue($reg->is_alumni);
        $this->assertSame($student->id, $reg->source_student_id);
        $this->assertSame('TKB-2025-001', $reg->source_nis);
        $this->assertSame('Muhammad Rayyan', $reg->full_name);
        $this->assertSame('81234567890', $reg->phone);
        $this->assertSame('Layak Observasi', $reg->status);
        $this->assertSame('Lolos Administrasi', $reg->administrative_status);
        $this->assertSame('Layak Observasi', $reg->observation_eligibility);

        // Admin index shows Alumni badge
        $this->actingAs($this->superAdmin)
            ->get(route('admin.registrations.index'))
            ->assertOk()
            ->assertSee('Alumni');
    }
}
