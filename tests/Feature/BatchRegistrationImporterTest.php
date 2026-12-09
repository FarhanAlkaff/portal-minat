<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Grade;
use App\Models\StudentCategory;
use App\Models\StudentRegistration;
use App\Models\User;
use App\Services\BatchRegistrationImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class BatchRegistrationImporterTest extends TestCase
{
    use RefreshDatabase;

    protected AcademicYear $year;
    protected Grade $grade;
    protected Campus $campus;
    protected StudentCategory $catBaru;
    protected StudentCategory $catPindahan;
    protected User $admin;
    protected BatchRegistrationImporter $importer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->year = AcademicYear::create(['name' => '2026/2027', 'start_year' => 2026, 'end_year' => 2027, 'is_active' => true]);
        $this->campus = Campus::create(['name' => 'Kampus Utama', 'address' => 'Palembang', 'is_active' => true]);
        $this->catBaru = StudentCategory::create(['name' => 'Siswa Baru', 'is_active' => true]);
        $this->catPindahan = StudentCategory::create(['name' => 'Pindahan', 'is_active' => true]);
        $this->grade = Grade::create(['code' => 'TK-A', 'name' => 'TK A', 'sort_order' => 1, 'is_active' => true]);

        \App\Models\RegistrationSequence::create([
            'academic_year_id' => $this->year->id,
            'grade_id' => $this->grade->id,
            'campus_id' => $this->campus->id,
            'last_sequence' => 0,
        ]);

        $this->admin = User::create([
            'name' => 'Super Administrator',
            'email' => 'admin@alazharcairoplg.sch.id',
            'password' => bcrypt('Admin@12345'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $this->importer = app(BatchRegistrationImporter::class);
    }

    private function createCsvFile(array $headers, array $rows): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'csv_');
        $handle = fopen($path, 'w');
        fputcsv($handle, $headers);
        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }
        fclose($handle);
        return new UploadedFile($path, 'test.csv', 'text/csv', null, true);
    }

    public function test_import_with_kategori_murid_siswa_baru_and_pindahan(): void
    {
        $headers = [
            'academic_year_name', 'grade_code', 'campus_name', 'kategori_murid',
            'full_name', 'nickname', 'gender', 'nisn', 'class',
            'birth_place', 'birth_date', 'family_status', 'child_order', 'address', 'phone', 'previous_school',
            'father_name', 'mother_name', 'grandfather_name', 'father_job', 'mother_job', 'father_phone', 'mother_phone',
            'date_creat',
        ];

        $rows = [
            // Row 1: Siswa Baru
            [
                '2026/2027', 'TK-A', 'Kampus Utama', 'Siswa Baru',
                'Calon Murid Baru', 'Baru', 'L', '', '',
                'Palembang', '2022-05-10', 'Anak Kandung', '1', 'Jl. Baru', '0811111111', '',
                'Ayah Baru', 'Ibu Baru', 'Kakek Baru', '', '', '', '',
                '2026-10-01 10:00:00',
            ],
            // Row 2: Pindahan
            [
                '2026/2027', 'TK-A', 'Kampus Utama', 'Pindahan',
                'Calon Murid Pindahan', 'Pindahan', 'P', '', '',
                'Palembang', '2022-06-15', 'Anak Kandung', '1', 'Jl. Pindahan', '0822222222', 'TK Lain',
                'Ayah Pindah', 'Ibu Pindah', 'Kakek Pindah', '', '', '', '',
                '2026-10-02 11:00:00',
            ],
            // Row 3: Kosong kategori -> harus default Siswa Baru
            [
                '2026/2027', 'TK-A', 'Kampus Utama', '',
                'Calon Murid Default', 'Default', 'L', '', '',
                'Palembang', '2022-07-20', 'Anak Kandung', '1', 'Jl. Default', '0833333333', '',
                'Ayah Default', 'Ibu Default', 'Kakek Default', '', '', '', '',
                '2026-10-03 12:00:00',
            ],
        ];

        $file = $this->createCsvFile($headers, $rows);
        $result = $this->importer->import($file, $this->admin->id);

        $this->assertEquals(3, $result['success']);
        $this->assertEquals(0, $result['failed']);

        $regBaru = StudentRegistration::where('full_name', 'Calon Murid Baru')->first();
        $this->assertNotNull($regBaru);
        $this->assertEquals($this->catBaru->id, $regBaru->student_category_id);

        $regPindahan = StudentRegistration::where('full_name', 'Calon Murid Pindahan')->first();
        $this->assertNotNull($regPindahan);
        $this->assertEquals($this->catPindahan->id, $regPindahan->student_category_id);

        $regDefault = StudentRegistration::where('full_name', 'Calon Murid Default')->first();
        $this->assertNotNull($regDefault);
        $this->assertEquals($this->catBaru->id, $regDefault->student_category_id);
    }

    public function test_import_with_legacy_category_name_header(): void
    {
        $headers = [
            'academic_year_name', 'grade_code', 'campus_name', 'category_name',
            'full_name', 'nickname', 'gender', 'nisn', 'class',
            'birth_place', 'birth_date', 'family_status', 'child_order', 'address', 'phone', 'previous_school',
            'father_name', 'mother_name', 'grandfather_name', 'father_job', 'mother_job', 'father_phone', 'mother_phone',
        ];

        $rows = [
            [
                '2026/2027', 'TK-A', 'Kampus Utama', 'Siswa Baru',
                'Anak Legacy Header', 'Legacy', 'P', '', '',
                'Palembang', '2022-04-10', 'Anak Kandung', '1', 'Jl. Legacy', '0844444444', '',
                'Ayah Legacy', 'Ibu Legacy', 'Kakek Legacy', '', '', '', '',
            ],
        ];

        $file = $this->createCsvFile($headers, $rows);
        $result = $this->importer->import($file, $this->admin->id);

        $this->assertEquals(1, $result['success']);
        $reg = StudentRegistration::where('full_name', 'Anak Legacy Header')->first();
        $this->assertEquals($this->catBaru->id, $reg->student_category_id);
    }

    public function test_reimport_updates_category_when_existing_data_had_different_category(): void
    {
        // Pendaftar sudah ada di DB dengan kategori Pindahan
        $existing = StudentRegistration::create([
            'registration_number' => 'TKA26-3-0001',
            'academic_year_id' => $this->year->id,
            'grade_id' => $this->grade->id,
            'campus_id' => $this->campus->id,
            'student_category_id' => $this->catPindahan->id, // Awalnya Pindahan
            'full_name' => 'Fulan Al-Azhar',
            'normalized_name' => \App\Services\NameNormalizer::normalize('Fulan Al-Azhar'),
            'nickname' => 'Fulan',
            'gender' => 'L',
            'birth_place' => 'Palembang',
            'birth_date' => '2022-03-01',
            'family_status' => 'Anak Kandung',
            'child_order' => 1,
            'address' => 'Jl. Palembang',
            'phone' => '0855555555',
            'father_name' => 'Ayah Fulan',
            'mother_name' => 'Ibu Fulan',
            'grandfather_name' => 'Kakek Fulan',
            'status' => 'Terdaftar',
            'administrative_status' => 'Menunggu Validasi',
            'observation_eligibility' => 'Belum Ditentukan',
            'age_reference_date' => '2026-07-01',
            'age_years' => 4,
            'age_months' => 4,
            'age_days' => 0,
            'age_validation_status' => 'Memenuhi',
            'verification_token' => \Illuminate\Support\Str::random(32),
        ]);

        $this->assertEquals($this->catPindahan->id, $existing->student_category_id);

        // Import ulang file CSV dengan data yang sama tapi kategori Siswa Baru
        $headers = [
            'academic_year_name', 'grade_code', 'campus_name', 'kategori_murid',
            'full_name', 'nickname', 'gender', 'nisn', 'class',
            'birth_place', 'birth_date', 'family_status', 'child_order', 'address', 'phone', 'previous_school',
            'father_name', 'mother_name', 'grandfather_name', 'father_job', 'mother_job', 'father_phone', 'mother_phone',
        ];

        $rows = [
            [
                '2026/2027', 'TK-A', 'Kampus Utama', 'Siswa Baru',
                'Fulan Al-Azhar', 'Fulan', 'L', '', '',
                'Palembang', '2022-03-01', 'Anak Kandung', '1', 'Jl. Palembang', '0855555555', '',
                'Ayah Fulan', 'Ibu Fulan', 'Kakek Fulan', '', '', '', '',
            ],
        ];

        $file = $this->createCsvFile($headers, $rows);
        $result = $this->importer->import($file, $this->admin->id);

        $this->assertEmpty($result['errors'], json_encode($result['errors']));
        $this->assertEquals(1, $result['success']);
        $existing->refresh();
        $this->assertEquals($this->catBaru->id, $existing->student_category_id);
    }

    public function test_import_with_km3_and_km7_campuses_resolves_correctly_and_assigns_proper_sequence(): void
    {
        $campusKm3 = Campus::create(['name' => 'Al-Azhar Cairo Palembang, KM 3', 'address' => 'Jl. Jend. Sudirman', 'is_active' => true]);
        $campusKm7 = Campus::create(['name' => 'Al-Azhar Cairo Palembang, KM 7', 'address' => 'Jl. Sukarela Ujung', 'is_active' => true]);

        $headers = [
            'academic_year_name', 'grade_code', 'campus_name', 'kategori_murid',
            'full_name', 'nickname', 'gender', 'nisn', 'class',
            'birth_place', 'birth_date', 'family_status', 'child_order', 'address', 'phone', 'previous_school',
            'father_name', 'mother_name', 'grandfather_name', 'father_job', 'mother_job', 'father_phone', 'mother_phone',
        ];

        $rows = [
            // Row 1: KM 3 Sudirman
            [
                '2026/2027', 'TK-A', 'KM 3', 'Siswa Baru',
                'Anak Sudirman', 'Sudirman', 'L', '', '',
                'Palembang', '2022-01-10', 'Anak Kandung', '1', 'Jl. Sudirman', '0811111111', '',
                'Ayah Sudirman', 'Ibu Sudirman', 'Kakek Sudirman', '', '', '', '',
            ],
            // Row 2: Sukarela KM 7
            [
                '2026/2027', 'TK-A', 'Sukarela', 'Siswa Baru',
                'Anak Sukarela', 'Sukarela', 'P', '', '',
                'Palembang', '2022-02-15', 'Anak Kandung', '1', 'Jl. Sukarela', '0822222222', '',
                'Ayah Sukarela', 'Ibu Sukarela', 'Kakek Sukarela', '', '', '', '',
            ],
            // Row 3: Alias kolom 'kampus' dengan nilai 'KM.7'
            [
                '2026/2027', 'TK-A', 'KM.7', 'Siswa Baru',
                'Anak Sukarela Dua', 'Sukarela 2', 'L', '', '',
                'Palembang', '2022-03-20', 'Anak Kandung', '1', 'Jl. Sukarela', '0833333333', '',
                'Ayah Sukarela 2', 'Ibu Sukarela 2', 'Kakek Sukarela 2', '', '', '', '',
            ],
        ];

        $file = $this->createCsvFile($headers, $rows);
        $result = $this->importer->import($file, $this->admin->id);

        $this->assertEquals(3, $result['success']);
        $this->assertEquals(0, $result['failed']);

        $regSudirman = StudentRegistration::where('full_name', 'Anak Sudirman')->first();
        $this->assertNotNull($regSudirman);
        $this->assertEquals($campusKm3->id, $regSudirman->campus_id);
        $this->assertStringContainsString('-3-', $regSudirman->registration_number);

        $regSukarela = StudentRegistration::where('full_name', 'Anak Sukarela')->first();
        $this->assertNotNull($regSukarela);
        $this->assertEquals($campusKm7->id, $regSukarela->campus_id);
        $this->assertStringContainsString('-7-', $regSukarela->registration_number);

        $regSukarela2 = StudentRegistration::where('full_name', 'Anak Sukarela Dua')->first();
        $this->assertNotNull($regSukarela2);
        $this->assertEquals($campusKm7->id, $regSukarela2->campus_id);
        $this->assertStringContainsString('-7-', $regSukarela2->registration_number);
    }

    public function test_reimport_duplicate_updates_campus_and_regenerates_registration_number(): void
    {
        $campusKm3 = Campus::create(['name' => 'Al-Azhar Cairo Palembang, KM 3', 'address' => 'Jl. Jend. Sudirman', 'is_active' => true]);
        $campusKm7 = Campus::create(['name' => 'Al-Azhar Cairo Palembang, KM 7', 'address' => 'Jl. Sukarela Ujung', 'is_active' => true]);

        // Awalnya terdaftar di KM 3
        $existing = StudentRegistration::create([
            'registration_number' => 'TKA26-3-0001',
            'academic_year_id' => $this->year->id,
            'grade_id' => $this->grade->id,
            'campus_id' => $campusKm3->id,
            'student_category_id' => $this->catBaru->id,
            'full_name' => 'Siswa Pindah Kampus',
            'normalized_name' => \App\Services\NameNormalizer::normalize('Siswa Pindah Kampus'),
            'nickname' => 'Pindah',
            'gender' => 'L',
            'birth_place' => 'Palembang',
            'birth_date' => '2022-04-01',
            'family_status' => 'Anak Kandung',
            'child_order' => 1,
            'address' => 'Jl. Palembang',
            'phone' => '0877777777',
            'father_name' => 'Ayah Pindah Kampus',
            'mother_name' => 'Ibu Pindah Kampus',
            'grandfather_name' => 'Kakek Pindah Kampus',
            'status' => 'Terdaftar',
            'administrative_status' => 'Menunggu Validasi',
            'observation_eligibility' => 'Belum Ditentukan',
            'age_reference_date' => '2026-07-01',
            'age_years' => 4,
            'age_months' => 3,
            'age_days' => 0,
            'age_validation_status' => 'Memenuhi',
            'verification_token' => \Illuminate\Support\Str::random(32),
        ]);

        $this->assertEquals($campusKm3->id, $existing->campus_id);
        $this->assertStringContainsString('-3-', $existing->registration_number);

        // Re-import dengan kampus Sukarela KM 7
        $headers = [
            'academic_year_name', 'grade_code', 'campus_name', 'kategori_murid',
            'full_name', 'nickname', 'gender', 'nisn', 'class',
            'birth_place', 'birth_date', 'family_status', 'child_order', 'address', 'phone', 'previous_school',
            'father_name', 'mother_name', 'grandfather_name', 'father_job', 'mother_job', 'father_phone', 'mother_phone',
        ];

        $rows = [
            [
                '2026/2027', 'TK-A', 'KM 7 (Sukarela)', 'Siswa Baru',
                'Siswa Pindah Kampus', 'Pindah', 'L', '', '',
                'Palembang', '2022-04-01', 'Anak Kandung', '1', 'Jl. Palembang', '0877777777', '',
                'Ayah Pindah Kampus', 'Ibu Pindah Kampus', 'Kakek Pindah Kampus', '', '', '', '',
            ],
        ];

        $file = $this->createCsvFile($headers, $rows);
        $result = $this->importer->import($file, $this->admin->id);

        $this->assertEmpty($result['errors'], json_encode($result['errors']));
        $this->assertEquals(1, $result['success']);

        // Sesuai aturan Poin 1 (boleh daftar di kampus berbeda), re-import di kampus KM 7 membuat registrasi baru untuk KM 7
        $km7Reg = StudentRegistration::where('campus_id', $campusKm7->id)
            ->where('normalized_name', 'siswa pindah kampus')
            ->first();
        $this->assertNotNull($km7Reg);
        $this->assertStringContainsString('-7-', $km7Reg->registration_number);
        $this->assertEquals($campusKm3->id, $existing->fresh()->campus_id);
    }

    public function test_import_with_zero_datetime_and_past_academic_year_is_skipped(): void
    {
        $headers = [
            'academic_year_name', 'grade_code', 'campus_name', 'kategori_murid',
            'full_name', 'nickname', 'gender', 'nisn', 'class',
            'birth_place', 'birth_date', 'family_status', 'child_order', 'address', 'phone', 'previous_school',
            'father_name', 'mother_name', 'grandfather_name', 'father_job', 'mother_job', 'father_phone', 'mother_phone',
            'date_creat',
        ];

        $rows = [
            // Row 1: date_creat 0000-00-00 00:00:00 dengan tahun aktif 2026/2027 -> berhasil masuk disesuaikan ke 2021-09-28
            [
                '2026/2027', 'TK-A', 'Kampus Utama', 'Siswa Baru',
                'Ahmad Raffa Al-Fatih', 'Raffa', 'L', '0', '1',
                'Palembang', '2020-09-01 00:00:00', 'Anak', '1', 'Komp. Citra Damai', '085758121319', '',
                'M. Ramdani Irfan', 'Fadlin Hadini', 'Fauzi', 'BUMN', 'Guru', '085758121319', '',
                '0000-00-00 00:00:00',
            ],
            // Row 2: date_creat 0000-00-00 dengan tahun aktif 2026/2027 -> berhasil masuk disesuaikan ke 2021-09-28
            [
                '2026/2027', 'TK-A', 'Kampus Utama', 'Siswa Baru',
                'Anak Tanggal Nol', 'Nol', 'P', '', '',
                'Palembang', '2020-05-15', 'Anak Kandung', '1', 'Jl. Merdeka', '081234567890', '',
                'Ayah Nol', 'Ibu Nol', 'Kakek Nol', '', '', '', '',
                '0000-00-00',
            ],
            // Row 3: Tahun ajaran lampau 2021/2022 -> dilewati (tidak masuk database)
            [
                '2021/2022', 'TK-A', 'Kampus Utama', 'Siswa Baru',
                'Anak Tahun Lampau', 'Lampau', 'L', '', '',
                'Palembang', '2016-05-10', 'Anak Kandung', '1', 'Jl. Lampau', '0899999999', '',
                'Ayah Lampau', 'Ibu Lampau', 'Kakek Lampau', '', '', '', '',
                '2021-08-10 10:00:00',
            ],
        ];

        $file = $this->createCsvFile($headers, $rows);
        $result = $this->importer->import($file, $this->admin->id);

        $this->assertEquals(2, $result['success']);
        $this->assertEquals(0, $result['failed']);

        // Siswa tahun aktif berhasil masuk
        $reg1 = StudentRegistration::where('full_name', 'Ahmad Raffa Al-Fatih')->first();
        $this->assertNotNull($reg1);
        $this->assertEquals('2021-09-28', \Carbon\Carbon::parse($reg1->registered_at)->format('Y-m-d'));
        $this->assertEquals('2020-09-01', \Carbon\Carbon::parse($reg1->birth_date)->format('Y-m-d'));

        $reg2 = StudentRegistration::where('full_name', 'Anak Tanggal Nol')->first();
        $this->assertNotNull($reg2);
        $this->assertEquals('2021-09-28', \Carbon\Carbon::parse($reg2->registered_at)->format('Y-m-d'));

        // Siswa tahun lampau TIDAK masuk ke database
        $regLampau = StudentRegistration::where('full_name', 'Anak Tahun Lampau')->first();
        $this->assertNull($regLampau);
    }

    public function test_duplicate_rows_in_same_file_updates_to_latest_row_data(): void
    {
        $headers = [
            'academic_year_name', 'grade_code', 'campus_name', 'kategori_murid',
            'full_name', 'nickname', 'gender', 'nisn', 'class',
            'birth_place', 'birth_date', 'family_status', 'child_order', 'address', 'phone', 'previous_school',
            'father_name', 'mother_name', 'grandfather_name', 'father_job', 'mother_job', 'father_phone', 'mother_phone',
            'date_creat',
        ];

        $rows = [
            // Baris awal: data belum lengkap / data lama
            [
                '2026/2027', 'TK-A', 'Kampus Utama', 'Siswa Baru',
                'Zafira Azzahra', 'Zaza', 'P', '', '',
                'Palembang', '2022-05-10', 'Anak Kandung', '1', 'Jl. Alamat Lama', '0811111111', 'TK Lama',
                'Ayah Lama', 'Ibu Lama', 'Kakek Lama', 'Buruh', 'IRT', '0811111112', '',
                '2026-10-01 10:00:00',
            ],
            // Baris berikutnya: data yang sama tetapi lebih lengkap / diperbarui
            [
                '2026/2027', 'TK-A', 'Kampus Utama', 'Pindahan',
                'Zafira Azzahra', 'Zafira', 'P', '1234567890', 'Kelas B2',
                'Palembang', '2022-05-10', 'Anak Kandung', '2', 'Jl. Alamat Baru No. 88', '0899999999', 'TK Unggulan',
                'Ayah Baru', 'Ibu Baru', 'Kakek Baru', 'Manajer', 'Dosen', '0899999991', '0899999992',
                '2026-10-15 14:30:00',
            ],
        ];

        $file = $this->createCsvFile($headers, $rows);
        $result = $this->importer->import($file, $this->admin->id);

        $this->assertEmpty($result['errors'], json_encode($result['errors']));
        $this->assertEquals(2, $result['success']);
        $this->assertEquals(0, $result['failed']);

        // Hanya ada 1 record di database
        $this->assertEquals(1, StudentRegistration::where('full_name', 'Zafira Azzahra')->count());

        $reg = StudentRegistration::where('full_name', 'Zafira Azzahra')->first();
        $this->assertNotNull($reg);

        // Data di database terbukti telah diganti dengan data baris terakhir (terbaru)
        $this->assertEquals('Zafira', $reg->nickname);
        $this->assertEquals('1234567890', $reg->nisn);
        $this->assertEquals('Kelas B2', $reg->class);
        $this->assertEquals('Jl. Alamat Baru No. 88', $reg->address);
        $this->assertEquals('0899999999', $reg->phone);
        $this->assertEquals('TK Unggulan', $reg->previous_school);
        $this->assertEquals('Ayah Baru', $reg->father_name);
        $this->assertEquals('Ibu Baru', $reg->mother_name);
        $this->assertEquals('Kakek Baru', $reg->grandfather_name);
        $this->assertEquals('Manajer', $reg->father_job);
        $this->assertEquals('Dosen', $reg->mother_job);
        $this->assertEquals('0899999991', $reg->father_phone);
        $this->assertEquals('0899999992', $reg->mother_phone);
        $this->assertEquals($this->catPindahan->id, $reg->student_category_id);
    }
}
