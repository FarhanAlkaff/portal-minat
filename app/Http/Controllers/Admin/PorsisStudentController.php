<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Grade;
use App\Models\Student;
use App\Models\StudentRegistration;
use App\Services\AuditLogger;
use App\Services\ImageOptimizer;
use App\Services\PorsisExcelService;
use App\Services\StudentNumberService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PorsisStudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with(['academicYear', 'grade', 'campus', 'registration']);

        // Filter Grade untuk non Super Admin
        $user = auth()->user();
        $allowedGradeIds = $user->accessibleGradeIds();
        if (!$user->isSuperAdmin()) {
            $query->whereIn('grade_id', $allowedGradeIds);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('full_name', 'like', "%{$s}%")
                    ->orWhere('student_number', 'like', "%{$s}%")
                    ->orWhere('nik', 'like', "%{$s}%")
                    ->orWhere('nisn', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->filled('grade_id')) {
            $query->where('grade_id', $request->grade_id);
        }

        if ($request->filled('campus_id')) {
            $query->where('campus_id', $request->campus_id);
        }

        if ($request->filled('completion_status')) {
            $query->where('data_completion_status', $request->completion_status);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Statistik ringkas
        $baseStats = Student::query();
        if (!$user->isSuperAdmin()) {
            $baseStats->whereIn('grade_id', $allowedGradeIds);
        }

        $stats = [
            'total' => (clone $baseStats)->count(),
            'lengkap' => (clone $baseStats)->where('data_completion_status', 'Lengkap')->count(),
            'belum_lengkap' => (clone $baseStats)->where('data_completion_status', 'Belum Lengkap')->count(),
            'sudirman' => (clone $baseStats)->where('campus_id', 1)->count(),
            'sukarela' => (clone $baseStats)->where('campus_id', 2)->count(),
        ];

        $students = $query->latest('id')->paginate(20)->withQueryString();

        $academicYears = AcademicYear::orderByDesc('start_year')->get();
        $grades = $user->accessibleGrades();
        $campuses = Campus::all();

        return view('admin.porsis.index', compact('students', 'stats', 'academicYears', 'grades', 'campuses'));
    }

    public function show(Student $student)
    {
        $this->checkStudentAccess($student);
        $student->load(['academicYear', 'grade', 'campus', 'registration']);

        $academicYears = AcademicYear::orderByDesc('start_year')->get();
        $grades = auth()->user()->accessibleGrades();
        $campuses = Campus::where('is_active', true)->get();

        return view('admin.porsis.show', compact('student', 'academicYears', 'grades', 'campuses'));
    }

    public function edit(Student $student)
    {
        $this->checkStudentAccess($student);
        $student->load(['academicYear', 'grade', 'campus', 'registration']);

        $academicYears = AcademicYear::orderByDesc('start_year')->get();
        $grades = auth()->user()->accessibleGrades();
        $campuses = Campus::all();

        return view('admin.porsis.edit', compact('student', 'academicYears', 'grades', 'campuses'));
    }

    public function update(Request $request, Student $student)
    {
        $this->checkStudentAccess($student);

        $validated = $request->validate([
            // Identitas PORSIS
            'student_number' => ['nullable', 'string', 'max:30', 'unique:students,student_number,' . $student->id],
            'status' => ['required', 'string', 'max:30'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'grade_id' => ['required', 'exists:grades,id'],
            'campus_id' => ['required', 'exists:campuses,id'],

            // Biodata Siswa
            'full_name' => ['required', 'string', 'max:191'],
            'nickname' => ['nullable', 'string', 'max:60'],
            'gender' => ['required', 'in:L,P'],
            'nik' => ['nullable', 'string', 'max:30'],
            'nisn' => ['nullable', 'string', 'max:30'],
            'birth_place' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date'],
            'religion' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:191'],
            'address' => ['required', 'string'],
            'child_order' => ['required', 'integer', 'min:1'],
            'kk_number' => ['nullable', 'string', 'max:30'],
            'siblings_count' => ['nullable', 'integer', 'min:0'],
            'grandfather_name' => ['nullable', 'string', 'max:191'],
            'transport_mode' => ['nullable', 'string', 'max:50'],
            'aspiration' => ['nullable', 'string', 'max:100'],
            'citizenship' => ['required', 'string', 'max:30'],
            'rt_rw' => ['nullable', 'string', 'max:30'],
            'kelurahan' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'phone' => ['required', 'string', 'max:50'],
            'birth_cert_no' => ['nullable', 'string', 'max:120'],
            'previous_school' => ['nullable', 'string', 'max:191'],
            'ijazah_no' => ['nullable', 'string', 'max:100'],
            'kks_no' => ['nullable', 'string', 'max:100'],
            'weight' => ['nullable', 'integer', 'min:5', 'max:200'],
            'height' => ['nullable', 'integer', 'min:40', 'max:250'],
            'distance_to_school' => ['nullable', 'integer', 'min:0', 'max:150'],
            'residence_type' => ['nullable', 'string', 'max:60'],

            // Biodata Ayah (Wajib Semua)
            'father_nik' => ['required', 'string', 'max:30'],
            'father_name' => ['required', 'string', 'max:191'],
            'father_birth_date' => ['required', 'date'],
            'father_phone' => ['required', 'string', 'max:50'],
            'father_income' => ['required', 'string', 'max:60'],
            'father_job' => ['required', 'string', 'max:100'],
            'father_education' => ['required', 'string', 'max:40'],

            // Biodata Ibu (Wajib Semua)
            'mother_nik' => ['required', 'string', 'max:30'],
            'mother_name' => ['required', 'string', 'max:191'],
            'mother_birth_date' => ['required', 'date'],
            'mother_phone' => ['required', 'string', 'max:50'],
            'mother_income' => ['required', 'string', 'max:60'],
            'mother_job' => ['required', 'string', 'max:100'],
            'mother_education' => ['required', 'string', 'max:40'],

            // Biodata Wali (Opsional)
            'guardian_relation' => ['nullable', 'string', 'max:50'],
            'guardian_nik' => ['nullable', 'string', 'max:30'],
            'guardian_name' => ['nullable', 'string', 'max:191'],
            'guardian_birth_date' => ['nullable', 'date'],
            'guardian_phone' => ['nullable', 'string', 'max:50'],
            'guardian_income' => ['nullable', 'string', 'max:60'],
            'guardian_job' => ['nullable', 'string', 'max:100'],
            'guardian_education' => ['nullable', 'string', 'max:40'],
        ]);

        $student->fill($validated);
        $student->checkCompletionStatus();
        $student->save();

        AuditLogger::log("Update biodata PORSIS {$student->full_name} ({$student->student_number})", $student);

        return redirect()->route('admin.students.show', $student->id)
            ->with('success', 'Data murid PORSIS berhasil diperbarui.');
    }

    public function updatePhoto(Request $request, Student $student)
    {
        $this->checkStudentAccess($student);

        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        if ($student->photo && Storage::disk('public')->exists($student->photo)) {
            Storage::disk('public')->delete($student->photo);
        }

        // Simpan foto otomatis dalam format WebP
        $student->photo = ImageOptimizer::storeAsWebp($request->file('photo'), 'students/photos', 'public');
        $student->save();

        AuditLogger::log("Update foto murid PORSIS {$student->full_name}", $student);

        return back()->with('success', 'Foto profil murid berhasil diperbarui.');
    }

    public function syncAccepted()
    {
        $accepted = StudentRegistration::where('status', 'Diterima')->get();
        $count = 0;
        foreach ($accepted as $reg) {
            Student::syncFromRegistration($reg);
            $count++;
        }

        return back()->with('success', "Sinkronisasi selesai. Sebanyak {$count} data pendaftaran diterima telah terintegrasi ke PORSIS.");
    }

    public function print(Student $student)
    {
        $this->checkStudentAccess($student);
        $student->load(['academicYear', 'grade', 'campus', 'registration']);

        return view('admin.porsis.print', compact('student'));
    }

    public function export(Request $request, PorsisExcelService $excel)
    {
        $query = Student::with(['academicYear', 'grade', 'campus']);
        $user = auth()->user();
        if (!$user->isSuperAdmin()) {
            $query->whereIn('grade_id', $user->accessibleGradeIds());
        }

        if ($request->filled('academic_year_id')) $query->where('academic_year_id', $request->academic_year_id);
        if ($request->filled('grade_id')) $query->where('grade_id', $request->grade_id);
        if ($request->filled('campus_id')) $query->where('campus_id', $request->campus_id);
        if ($request->filled('completion_status')) $query->where('data_completion_status', $request->completion_status);
        if ($request->filled('status')) $query->where('status', $request->status);

        $students = $query->orderBy('grade_id')->orderBy('full_name')->get();
        $spreadsheet = $excel->buildExportSpreadsheet($students);
        $filename = 'porsis_siswa_' . now()->format('YmdHis') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function importTemplate(PorsisExcelService $excel)
    {
        $spreadsheet = $excel->buildTemplateSpreadsheet();

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'template_import_porsis.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function importStore(Request $request, PorsisExcelService $excel)
    {
        $request->validate([
            'excel_file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:10240'],
        ], [
            'excel_file.required' => 'File Excel wajib dipilih.',
            'excel_file.mimes' => 'Format file harus .xlsx, .xls, atau .csv.',
        ]);

        $user = auth()->user();
        $allowedGradeIds = $user->isSuperAdmin() ? null : $user->accessibleGradeIds();

        $result = $excel->import($request->file('excel_file'), $allowedGradeIds);

        AuditLogger::log("Import Excel PORSIS: {$result['created']} baru, {$result['updated']} diperbarui, {$result['skipped']} dilewati.");

        $msg = "Import Excel selesai: {$result['created']} data baru ditambahkan, {$result['updated']} data diperbarui";
        if ($result['skipped'] > 0) {
            $msg .= ", {$result['skipped']} baris dilewati.";
        } else {
            $msg .= '.';
        }

        return back()
            ->with('success', $msg)
            ->with('import_errors', $result['errors']);
    }

    public function promote(Request $request, Student $student)
    {
        $this->checkStudentAccess($student);

        $data = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'grade_id' => ['required', 'exists:grades,id'],
            'campus_id' => ['required', 'exists:campuses,id'],
        ]);

        $user = auth()->user();
        if (!$user->isSuperAdmin() && !in_array((int) $data['grade_id'], $user->accessibleGradeIds())) {
            abort(403, 'Anda tidak memiliki hak akses untuk grade tujuan.');
        }

        $targetGrade = Grade::findOrFail($data['grade_id']);

        $newStudent = DB::transaction(function () use ($student, $data, $targetGrade) {
            $copy = $student->replicate(['student_registration_id', 'student_number', 'created_at', 'updated_at']);
            $copy->student_registration_id = null;
            $copy->academic_year_id = (int) $data['academic_year_id'];
            $copy->grade_id = (int) $data['grade_id'];
            $copy->campus_id = (int) $data['campus_id'];
            $copy->status = 'Aktif';
            $copy->previous_school = 'Al-Azhar Cairo Palembang (' . ($student->grade?->code ?? 'Jenjang Sebelumnya') . ')';
            $copy->student_number = StudentNumberService::generate(
                (int) $data['academic_year_id'],
                (int) $data['grade_id'],
                (int) $data['campus_id']
            );
            $copy->checkCompletionStatus();
            $copy->save();

            $student->status = 'Lulus';
            $student->save();

            return $copy;
        });

        AuditLogger::log("Promosi / Lanjut Grade PORSIS {$student->full_name} ke {$targetGrade->code} (NIS baru: {$newStudent->student_number})", $newStudent);

        return redirect()->route('admin.students.show', $newStudent->id)
            ->with('success', "Berhasil melanjutkan ananda {$newStudent->full_name} ke jenjang {$targetGrade->code} dengan NIS baru: {$newStudent->student_number}. Data lama tetap tersimpan sebagai arsip.");
    }

    private function checkStudentAccess(Student $student): void
    {
        $user = auth()->user();
        if ($user->isSuperAdmin()) {
            return;
        }

        $allowedGradeIds = $user->accessibleGradeIds();
        if (!in_array($student->grade_id, $allowedGradeIds)) {
            abort(403, 'Anda tidak memiliki hak akses untuk grade murid ini.');
        }
    }
}
