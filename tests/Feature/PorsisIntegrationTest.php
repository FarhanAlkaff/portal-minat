<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Grade;
use App\Models\Student;
use App\Models\StudentCategory;
use App\Models\StudentRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PorsisIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private AcademicYear $year;
    private Grade $grade;
    private Campus $campus;
    private StudentCategory $category;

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

        $this->campus = Campus::create([
            'name' => 'Kampus Sudirman',
            'address' => 'Jl. Jendral Sudirman',
        ]);

        $this->category = StudentCategory::create([
            'name' => 'Umum',
        ]);

        $this->admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@alazhar.test',
            'username' => 'admin',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
        ]);
    }

    private function createRegistration(string $status = 'Terdaftar'): StudentRegistration
    {
        return StudentRegistration::create([
            'registration_number' => 'SD26-1-0001',
            'academic_year_id' => $this->year->id,
            'grade_id' => $this->grade->id,
            'campus_id' => $this->campus->id,
            'student_category_id' => $this->category->id,
            'full_name' => 'Muhammad Mizan Galih Wicaksono',
            'normalized_name' => 'muhammad mizan galih wicaksono',
            'nickname' => 'Mizan',
            'gender' => 'L',
            'birth_place' => 'Palembang',
            'birth_date' => '2016-04-18',
            'family_status' => 'Anak Kandung',
            'child_order' => 2,
            'address' => 'Jalan Sintraman Jaya No. 131 Palembang',
            'phone' => '085273559055',
            'previous_school' => 'TK Al-Ikhwan Palembang',
            'father_name' => 'Alvino Pradhana Agung VSP.',
            'mother_name' => 'Arpita Pitriyanti',
            'grandfather_name' => 'Suyono',
            'father_job' => 'PNS',
            'mother_job' => 'PNS',
            'father_phone' => '081334454837',
            'mother_phone' => '085273559055',
            'status' => $status,
            'age_reference_date' => '2026-07-01',
            'age_years' => 10,
            'age_months' => 2,
            'age_days' => 13,
            'verification_token' => 'token-test-1234567890',
        ]);
    }

    public function test_accepted_registration_automatically_creates_student_in_porsis(): void
    {
        $reg = $this->createRegistration('Diterima');

        $this->assertDatabaseHas('students', [
            'student_registration_id' => $reg->id,
            'full_name' => 'Muhammad Mizan Galih Wicaksono',
            'status' => 'Aktif',
            'data_completion_status' => 'Belum Lengkap',
        ]);

        $student = Student::where('student_registration_id', $reg->id)->first();
        $this->assertNotNull($student);
        $this->assertNotNull($student->student_number);
        $this->assertEquals('Alvino Pradhana Agung VSP.', $student->father_name);
        $this->assertEquals('Arpita Pitriyanti', $student->mother_name);
    }

    private function verifiedSession(StudentRegistration $reg): array
    {
        return ["verified_registration_{$reg->registration_number}" => now()->addHours(2)->timestamp];
    }

    public function test_otm_cannot_access_porsis_form_if_not_accepted(): void
    {
        $reg = $this->createRegistration('Terdaftar');

        // Tanpa verifikasi tanggal lahir -> diarahkan ke Cek Pendaftaran
        $this->get(route('porsis.form', $reg->registration_number))
            ->assertRedirect(route('registration.check', ['number' => $reg->registration_number, 'redirect_to' => 'porsis']));

        // Sudah terverifikasi tapi belum Diterima -> diarahkan ke halaman hasil pendaftaran
        $this->withSession($this->verifiedSession($reg))
            ->get(route('porsis.form', $reg->registration_number))
            ->assertRedirect(route('registration.result', $reg->registration_number));
    }

    public function test_otm_can_access_porsis_form_if_accepted(): void
    {
        $reg = $this->createRegistration('Diterima');

        $response = $this->withSession($this->verifiedSession($reg))
            ->get(route('porsis.form', $reg->registration_number));
        $response->assertOk();
        $response->assertSee('Muhammad Mizan Galih Wicaksono');
        $response->assertSee('Lengkapi Biodata Portal Siswa (PORSIS)');
    }

    public function test_otm_can_submit_additional_porsis_data_and_status_becomes_lengkap(): void
    {
        Storage::fake('public');
        $reg = $this->createRegistration('Diterima');

        $payload = [
            'photo' => UploadedFile::fake()->image('mizan.jpg', 400, 500),
            'nickname' => 'Mizan',
            'nik' => '1671011804160001',
            'kk_number' => '1671091108110004',
            'birth_cert_no' => '1671-LU-12062016-0002',
            'nisn' => '0012345678',
            'citizenship' => 'WNI',
            'religion' => 'Islam',
            'child_order' => 2,
            'siblings_count' => 2,
            'grandfather_name' => 'Suyono',
            'transport_mode' => 'Pribadi',
            'aspiration' => 'Polisi',
            'email' => 'apavsp@gmail.com',
            'phone' => '085273559055',
            'address' => 'Jalan Sintraman Jaya No. 131 Palembang',
            'rt_rw' => '32 / 9',
            'kelurahan' => '20 Ilir D II',
            'kecamatan' => 'Kemuning',
            'postal_code' => '30126',
            'weight' => 19,
            'height' => 116,
            'distance_to_school' => 4,
            'residence_type' => 'Bersama Orang Tua',
            'previous_school' => 'TK Al-Ikhwan Palembang',

            // Data Ayah
            'father_nik' => '1671010101870001',
            'father_name' => 'Alvino Pradhana Agung VSP.',
            'father_birth_date' => '1987-01-01',
            'father_phone' => '081334454837',
            'father_education' => 'D4 / S1',
            'father_job' => 'PNS',
            'father_income' => 'Rp. 14.000.000',

            // Data Ibu
            'mother_nik' => '1671011812880002',
            'mother_name' => 'Arpita Pitriyanti',
            'mother_birth_date' => '1988-12-18',
            'mother_phone' => '085273559055',
            'mother_education' => 'D4 / S1',
            'mother_job' => 'PNS',
            'mother_income' => 'Rp. 8.000.000',
        ];

        $response = $this->withSession($this->verifiedSession($reg))
            ->post(route('porsis.submit', $reg->registration_number), $payload);
        $response->assertRedirect(route('porsis.show', $reg->registration_number));

        $this->assertDatabaseHas('students', [
            'student_registration_id' => $reg->id,
            'nik' => '1671011804160001',
            'kk_number' => '1671091108110004',
            'aspiration' => 'Polisi',
            'father_income' => 'Rp. 14.000.000',
            'data_completion_status' => 'Lengkap',
        ]);
    }

    public function test_admin_can_view_porsis_student_list_and_detail(): void
    {
        $reg = $this->createRegistration('Diterima');
        $student = Student::where('student_registration_id', $reg->id)->firstOrFail();

        $response = $this->actingAs($this->admin)->get(route('admin.students.index'));
        $response->assertOk();
        $response->assertSee('Muhammad Mizan Galih Wicaksono');
        $response->assertSee('PORTAL SISWA (PORSIS)');

        $detailResponse = $this->actingAs($this->admin)->get(route('admin.students.show', $student->id));
        $detailResponse->assertOk();
        $detailResponse->assertSee('Biodata Ayah');
        $detailResponse->assertSee('Biodata Ibu');
        $detailResponse->assertSee('Biodata Wali Murid');
    }

    public function test_grade_admin_can_access_porsis_safely(): void
    {
        $gradeAdmin = User::create([
            'name' => 'Admin SD',
            'email' => 'admin.sd@alazhar.test',
            'username' => 'admin.sd',
            'password' => bcrypt('password'),
            'role' => 'grade_admin',
        ]);
        $gradeAdmin->grades()->attach($this->grade->id);

        $reg = $this->createRegistration('Diterima');
        $student = Student::where('student_registration_id', $reg->id)->firstOrFail();

        $response = $this->actingAs($gradeAdmin)->get(route('admin.students.index'));
        $response->assertOk();
        $response->assertSee('Muhammad Mizan Galih Wicaksono');

        $showResponse = $this->actingAs($gradeAdmin)->get(route('admin.students.show', $student->id));
        $showResponse->assertOk();
    }

    public function test_photo_uploaded_is_automatically_converted_to_webp(): void
    {
        Storage::fake('public');

        $reg = $this->createRegistration('Diterima');
        $student = Student::where('student_registration_id', $reg->id)->firstOrFail();

        $photoFile = UploadedFile::fake()->image('calon_murid.jpg', 800, 1000);

        $payload = [
            'photo' => $photoFile,
            'nik' => '1671011804160001',
            'citizenship' => 'WNI',
            'religion' => 'Islam',
            'child_order' => 1,
            'phone' => '081234567890',
            'address' => 'Jl. Palembang',
            'father_nik' => '1671010101850001',
            'father_name' => 'Alvino Pradhana',
            'father_birth_date' => '1985-01-01',
            'father_phone' => '081234567891',
            'father_education' => 'D4 / S1',
            'father_job' => 'PNS',
            'father_income' => 'Rp. 10.000.000',
            'mother_nik' => '1671010101880002',
            'mother_name' => 'Arpita Pitriyanti',
            'mother_birth_date' => '1988-12-18',
            'mother_phone' => '081234567892',
            'mother_education' => 'D4 / S1',
            'mother_job' => 'PNS',
            'mother_income' => 'Rp. 8.000.000',
        ];

        $response = $this->withSession($this->verifiedSession($reg))
            ->post(route('porsis.submit', $reg->registration_number), $payload);
        $response->assertRedirect(route('porsis.show', $reg->registration_number));

        $student->refresh();
        $this->assertNotNull($student->photo);
        $this->assertStringEndsWith('.webp', $student->photo);
        Storage::disk('public')->assertExists($student->photo);
    }

    public function test_parent_data_father_and_mother_are_strictly_required(): void
    {
        $reg = $this->createRegistration('Diterima');

        // Submit form without complete father and mother data
        $response = $this->withSession($this->verifiedSession($reg))
            ->post(route('porsis.submit', $reg->registration_number), [
            'nik' => '1671011804160001',
            'citizenship' => 'WNI',
            'religion' => 'Islam',
            'phone' => '081234567890',
            'address' => 'Jl. Palembang',
            // Missing all father & mother fields
        ]);

        $response->assertSessionHasErrors([
            'father_nik',
            'father_name',
            'father_birth_date',
            'father_phone',
            'father_income',
            'father_job',
            'father_education',
            'mother_nik',
            'mother_name',
            'mother_birth_date',
            'mother_phone',
            'mother_income',
            'mother_job',
            'mother_education',
        ]);
    }
}
