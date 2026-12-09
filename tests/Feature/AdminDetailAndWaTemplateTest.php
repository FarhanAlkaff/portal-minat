<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Grade;
use App\Models\InformationSetting;
use App\Models\StudentCategory;
use App\Models\User;
use App\Services\RegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDetailAndWaTemplateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_grade_can_view_detail_edit_wa_template_and_send_custom_wa_message(): void
    {
        $year = AcademicYear::create(['name' => '2027/2028', 'start_year' => 2027, 'end_year' => 2028, 'is_active' => true]);
        $grade = Grade::create(['code' => 'TK-A', 'name' => 'TK A', 'is_active' => true]);
        $category = StudentCategory::create(['name' => 'Umum', 'is_active' => true]);
        $campus = Campus::create(['name' => 'Sudirman', 'address' => 'KM 3', 'is_active' => true]);

        $admin = User::factory()->create(['role' => 'admin_grade']);
        $admin->grades()->attach($grade->id);

        $reg = app(RegistrationService::class)->register([
            'academic_year_id' => $year->id,
            'grade_id' => $grade->id,
            'campus_id' => $campus->id,
            'student_category_id' => $category->id,
            'full_name' => 'Acha Putri',
            'nickname' => 'Acha',
            'birth_place' => 'Palembang',
            'birth_date' => '2023-05-10',
            'gender' => 'P',
            'family_status' => 'Anak Kandung',
            'address' => 'Jl. Sudirman',
            'child_order' => 1,
            'father_name' => 'Yusuf',
            'mother_name' => 'Muzena',
            'grandfather_name' => 'Taufiq',
            'phone' => '081234567890',
        ], null, true)['registration'];

        // 1. Detail page renders cleanly for admin_grade
        $this->actingAs($admin)->get(route('admin.registrations.show', $reg))
            ->assertOk()
            ->assertSee('Langkah 1: Validasi Berkas Administrasi')
            ->assertSee('Langkah 2: Jadwal Observasi & Pesan WhatsApp')
            ->assertSee('Langkah 3: Hasil Observasi & Keputusan Akhir')
            ->assertSee('Edit Template Default');

        // 2. Save custom default WA template
        $this->actingAs($admin)->post(route('admin.registrations.wa-template'), [
            'wa_observation_template' => 'Halo {nama_anak} ({no_pendaftaran}), hadir pada {tanggal} jam {waktu} di {lokasi}.',
        ])->assertRedirect();

        $this->assertEquals(
            'Halo {nama_anak} ({no_pendaftaran}), hadir pada {tanggal} jam {waktu} di {lokasi}.',
            InformationSetting::get('wa_observation_template')
        );

        // 3. Schedule observation with custom edited WA message
        $customMsg = 'Pesan khusus untuk Acha Putri pada hari Senin.';
        $obsRes = $this->actingAs($admin)->post(route('admin.registrations.observation', $reg), [
            'observation_date' => '2027-02-15',
            'observation_time' => '09:00',
            'observation_location' => 'Kampus Sudirman',
            'wa_message' => $customMsg,
        ]);

        $obsRes->assertRedirect();
        $waSession = session('wa');
        $this->assertNotNull($waSession);
        $this->assertStringContainsString(rawurlencode($customMsg), $waSession['wa_link']);
    }
}
