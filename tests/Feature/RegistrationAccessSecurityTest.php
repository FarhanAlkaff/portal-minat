<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Grade;
use App\Models\StudentCategory;
use App\Models\StudentRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationAccessSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected AcademicYear $year;
    protected Grade $grade;
    protected Campus $campus;
    protected StudentCategory $category;
    protected StudentRegistration $studentA;
    protected StudentRegistration $studentB;
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->year = AcademicYear::create(['name' => '2026/2027', 'start_year' => 2026, 'end_year' => 2027, 'is_active' => true]);
        $this->campus = Campus::create(['name' => 'Kampus Utama', 'address' => 'Palembang', 'is_active' => true]);
        $this->category = StudentCategory::create(['name' => 'Siswa Baru', 'is_active' => true]);
        $this->grade = Grade::create(['code' => 'TK-B', 'name' => 'TK B', 'sort_order' => 1, 'is_active' => true]);

        $this->admin = User::create([
            'name' => 'Super Administrator',
            'email' => 'admin@alazharcairoplg.sch.id',
            'password' => bcrypt('Admin@12345'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $this->studentA = $this->createRegistration('TKB28-3-0052', 'Shazia Adeeva Masyura', '2022-07-02');
        $this->studentB = $this->createRegistration('TKB28-3-0053', 'Reygan Dirandra', '2022-05-15');
    }

    private function createRegistration(string $number, string $name, string $birthDate): StudentRegistration
    {
        return StudentRegistration::create([
            'registration_number' => $number,
            'academic_year_id' => $this->year->id,
            'grade_id' => $this->grade->id,
            'campus_id' => $this->campus->id,
            'student_category_id' => $this->category->id,
            'full_name' => $name,
            'normalized_name' => strtoupper($name),
            'nickname' => $name,
            'gender' => 'P',
            'birth_place' => 'Palembang',
            'birth_date' => $birthDate,
            'family_status' => 'Anak Kandung',
            'child_order' => 1,
            'address' => 'Jl. Sudirman',
            'phone' => '081234567890',
            'father_name' => 'Ayah',
            'mother_name' => 'Ibu',
            'grandfather_name' => 'Kakek',
            'status' => 'Terdaftar',
            'administrative_status' => 'Menunggu Validasi',
            'observation_eligibility' => 'Belum Ditentukan',
            'age_reference_date' => '2026-07-01',
            'age_years' => 4,
            'age_months' => 0,
            'age_days' => 0,
            'age_validation_status' => 'Memenuhi',
            'verification_token' => \Illuminate\Support\Str::random(32),
        ]);
    }

    public function test_direct_manual_url_access_to_hasil_is_blocked_and_redirects_to_cek(): void
    {
        $response = $this->get(route('registration.result', 'TKB28-3-0052'));

        $response->assertRedirect(route('registration.check', ['number' => 'TKB28-3-0052']));
        $response->assertSessionHas('error');
    }

    public function test_direct_pdf_download_is_blocked_without_verification(): void
    {
        $response = $this->get(route('registration.pdf', 'TKB28-3-0052'));

        $response->assertRedirect(route('registration.check', ['number' => 'TKB28-3-0052']));
        $response->assertSessionHas('error');
    }

    public function test_verifying_via_cek_form_grants_access_to_hasil(): void
    {
        // Cari melalui /pendaftaran/cek dengan nama/nomor dan tanggal lahir yang benar
        $checkResponse = $this->post(route('registration.check'), [
            'registration_number' => 'TKB28-3-0052',
            'birth_date' => '2022-07-02',
        ]);

        $checkResponse->assertRedirect(route('registration.result', 'TKB28-3-0052'));

        // Akses halaman hasil setelah verifikasi berhasil
        $resultResponse = $this->get(route('registration.result', 'TKB28-3-0052'));
        $resultResponse->assertOk();
        $resultResponse->assertSee('TKB28-3-0052');
        $resultResponse->assertSee('Shazia Adeeva Masyura');
    }

    public function test_changing_number_manually_to_another_student_is_blocked(): void
    {
        // Verifikasi student A
        $this->post(route('registration.check'), [
            'registration_number' => 'TKB28-3-0052',
            'birth_date' => '2022-07-02',
        ]);

        // Coba ganti manual URL ke student B (TKB28-3-0053)
        $tamperedResponse = $this->get(route('registration.result', 'TKB28-3-0053'));

        $tamperedResponse->assertRedirect(route('registration.check', ['number' => 'TKB28-3-0053']));
        $tamperedResponse->assertSessionHas('error');
    }

    public function test_authenticated_admin_is_also_redirected_to_check_when_accessing_public_hasil_directly(): void
    {
        $response = $this->actingAs($this->admin)->get(route('registration.result', 'TKB28-3-0052'));

        $response->assertRedirect(route('registration.check', ['number' => 'TKB28-3-0052']));
        $response->assertSessionHas('error');
    }

    public function test_authenticated_admin_can_download_pdf_via_admin_route(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.registrations.pdf', $this->studentA->id));

        $response->assertOk();
    }
}
