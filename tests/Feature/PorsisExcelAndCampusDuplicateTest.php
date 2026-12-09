<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Grade;
use App\Models\Student;
use App\Models\StudentCategory;
use App\Models\User;
use App\Services\PorsisExcelService;
use App\Services\RegistrationService;
use App\Services\StudentNumberService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class PorsisExcelAndCampusDuplicateTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_register_twice_in_different_campuses_but_not_same_campus(): void
    {
        $year = AcademicYear::create(['name' => '2027/2028', 'start_year' => 2027, 'end_year' => 2028, 'is_active' => true]);
        $grade = Grade::create(['code' => 'SD', 'name' => 'Sekolah Dasar', 'is_active' => true]);
        $category = StudentCategory::create(['name' => 'Umum', 'is_active' => true]);
        $c1 = Campus::create(['name' => 'Sudirman', 'address' => 'KM 3', 'is_active' => true]);
        $c2 = Campus::create(['name' => 'Sukarela', 'address' => 'KM 7', 'is_active' => true]);

        $service = app(RegistrationService::class);

        $basePayload = [
            'academic_year_id' => $year->id,
            'grade_id' => $grade->id,
            'student_category_id' => $category->id,
            'full_name' => 'Ahmad Zaki',
            'nickname' => 'Zaki',
            'birth_place' => 'Palembang',
            'birth_date' => '2020-05-10',
            'gender' => 'L',
            'family_status' => 'Anak Kandung',
            'address' => 'Jl. Sudirman',
            'child_order' => 1,
            'father_name' => 'Yusuf',
            'mother_name' => 'Muzena',
            'grandfather_name' => 'Taufiq',
            'phone' => '081234567890',
        ];

        $res1 = $service->register($basePayload + ['campus_id' => $c1->id], null, true);
        $this->assertEquals('created', $res1['status']);

        $res2 = $service->register($basePayload + ['campus_id' => $c2->id], null, true);
        $this->assertEquals('created', $res2['status']);

        $resDup = $service->register($basePayload + ['campus_id' => $c1->id], null, true);
        $this->assertEquals('duplicate', $resDup['status']);
    }

    public function test_custom_nis_format_per_grade_and_promote_generates_new_nis(): void
    {
        $year26 = AcademicYear::create(['name' => '2026/2027', 'start_year' => 2026, 'end_year' => 2027, 'is_active' => false]);
        $year27 = AcademicYear::create(['name' => '2027/2028', 'start_year' => 2027, 'end_year' => 2028, 'is_active' => true]);
        $sd = Grade::create(['code' => 'SD', 'nis_format' => 'SD-{YY}-{SEQ3}', 'name' => 'SD', 'is_active' => true]);
        $smp = Grade::create(['code' => 'SMP', 'nis_format' => 'SMP-{YY}-{CAMPUS}-{SEQ}', 'name' => 'SMP', 'is_active' => true]);
        $campus = Campus::create(['name' => 'Sudirman', 'address' => 'KM 3', 'is_active' => true]);

        $nisSd = StudentNumberService::generate($year26->id, $sd->id, $campus->id);
        $this->assertEquals('SD-26-001', $nisSd);

        $student = Student::create([
            'academic_year_id' => $year26->id,
            'grade_id' => $sd->id,
            'campus_id' => $campus->id,
            'student_number' => $nisSd,
            'status' => 'Aktif',
            'full_name' => 'Siti Aminah',
            'birth_place' => 'Palembang',
            'birth_date' => '2014-05-01',
            'gender' => 'P',
            'address' => 'Palembang',
            'father_name' => 'Ayah',
            'mother_name' => 'Ibu',
        ]);

        $admin = User::factory()->create(['role' => 'super_admin']);
        $response = $this->actingAs($admin)->post(route('admin.students.promote', $student->id), [
            'academic_year_id' => $year27->id,
            'grade_id' => $smp->id,
            'campus_id' => $campus->id,
        ]);

        $response->assertRedirect();
        $student->refresh();
        $this->assertEquals('Lulus', $student->status);

        $promoted = Student::where('grade_id', $smp->id)->first();
        $this->assertNotNull($promoted);
        $this->assertEquals("SMP-27-{$campus->id}-0001", $promoted->student_number);
    }

    public function test_excel_export_and_porsis_excel_import(): void
    {
        $year = AcademicYear::create(['name' => '2026/2027', 'start_year' => 2026, 'end_year' => 2027, 'is_active' => true]);
        $grade = Grade::create(['code' => 'SD', 'nis_format' => 'SD{YY}-{SEQ3}', 'name' => 'SD', 'is_active' => true]);
        $campus = Campus::create(['name' => 'Sudirman', 'address' => 'KM 3', 'is_active' => true]);
        $admin = User::factory()->create(['role' => 'super_admin']);

        // 1. Test Registrations Excel Export
        $exportRes = $this->actingAs($admin)->get(route('admin.registrations.export'));
        $exportRes->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $exportRes->headers->get('content-type')
        );

        // 2. Test PORSIS Excel Import from Template
        $excelService = app(PorsisExcelService::class);
        $spreadsheet = $excelService->buildTemplateSpreadsheet();
        $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'test_porsis_import.xlsx';
        (new Xlsx($spreadsheet))->save($tmpPath);

        $uploaded = new UploadedFile($tmpPath, 'test_porsis_import.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
        $result = $excelService->import($uploaded);

        @unlink($tmpPath);

        $this->assertEquals(1, $result['created']);
        $this->assertEquals(0, $result['skipped']);
        $imported = Student::first();
        $this->assertNotNull($imported);
        $this->assertEquals('SD26-001', $imported->student_number);
        $this->assertEquals('Ahmad Zaki Contoh', $imported->full_name);
    }
}
