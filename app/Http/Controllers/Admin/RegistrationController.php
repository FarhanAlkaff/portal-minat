<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Grade;
use App\Models\RegistrationNote;
use App\Models\RegistrationStatusHistory;
use App\Models\StudentCategory;
use App\Models\StudentRegistration;
use App\Services\AuditLogger;
use App\Services\PdfService;
use App\Services\RegistrationService;
use App\Http\Requests\StoreRegistrationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class RegistrationController extends Controller
{
    public function __construct(private RegistrationService $registrationService, private PdfService $pdfService) {}

    private function checkGradeAccess(StudentRegistration $registration): void
    {
        $user = auth()->user();
        if ($user && !$user->isSuperAdmin() && !in_array($registration->grade_id, $user->accessibleGradeIds())) {
            abort(403, 'Anda tidak memiliki hak akses untuk data pendaftaran jenjang ini.');
        }
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $allowedGradeIds = $user->accessibleGradeIds();

        $q = StudentRegistration::query()->with(['grade', 'academicYear', 'campus']);

        if (!$user->isSuperAdmin()) {
            $q->whereIn('grade_id', $allowedGradeIds);
        }

        if ($v = $request->query('academic_year_id')) $q->where('academic_year_id', $v);
        if ($v = $request->query('grade_id')) {
            if ($user->isSuperAdmin() || in_array((int)$v, $allowedGradeIds)) {
                $q->where('grade_id', $v);
            }
        }
        if ($v = $request->query('campus_id')) $q->where('campus_id', $v);
        if ($v = $request->query('status')) $q->where('status', $v);
        if ($v = $request->query('administrative_status')) $q->where('administrative_status', $v);
        if ($v = $request->query('observation_eligibility')) $q->where('observation_eligibility', $v);
        if ($v = $request->query('search')) {
            $q->where(function ($qq) use ($v) {
                $qq->where('registration_number', 'like', "%{$v}%")
                    ->orWhere('full_name', 'like', "%{$v}%")
                    ->orWhere('nisn', 'like', "%{$v}%")
                    ->orWhere('father_name', 'like', "%{$v}%")
                    ->orWhere('mother_name', 'like', "%{$v}%")
                    ->orWhere('phone', 'like', "%{$v}%");
            });
        }

        $registrations = $q->latest('id')->paginate(15)->withQueryString();
        $filters = [
            'years' => AcademicYear::orderByDesc('start_year')->get(),
            'grades' => $user->accessibleGrades(onlyActive: false),
            'campuses' => Campus::orderBy('name')->get(),
            'statuses' => ['Terdaftar', 'Menunggu Validasi', 'Lolos Administrasi', 'Tidak Lolos Administrasi', 'Layak Observasi', 'Dipanggil Observasi', 'Observasi Selesai', 'Lulus Observasi', 'Tidak Lulus Observasi', 'Diterima', 'Ditolak'],
        ];

        return view('admin.registrations.index', compact('registrations', 'filters'));
    }

    public function create()
    {
        $user = auth()->user();
        return view('admin.registrations.create', [
            'grades' => $user->accessibleGrades(onlyActive: true)->load('ageRule'),
            'years' => AcademicYear::orderByDesc('start_year')->get(),
            'campuses' => Campus::where('is_active', true)->get(),
            'categories' => StudentCategory::where('is_active', true)->get(),
        ]);
    }

    public function store(StoreRegistrationRequest $request)
    {
        $user = auth()->user();
        $gradeId = (int)$request->input('grade_id');
        if (!$user->isSuperAdmin() && !in_array($gradeId, $user->accessibleGradeIds())) {
            return back()->withErrors(['grade_id' => 'Anda tidak memiliki hak akses untuk mendaftarkan jenjang ini.'])->withInput();
        }

        try {
            // Admin dapat menginput pendaftar offline/lama walaupun usia belum memenuhi (allowUnderage: true)
            $result = $this->registrationService->register($request->validated(), auth()->id(), allowUnderage: true);
        } catch (\RuntimeException $e) {
            return back()->withErrors(['age' => $e->getMessage()])->withInput();
        }
        $reg = $result['registration'];
        AuditLogger::log("Admin membuat pendaftaran {$reg->registration_number}", $reg);

        if ($result['status'] === 'duplicate') {
            return redirect()->route('admin.registrations.show', $reg->id)->with('info', 'Data sudah ada — menampilkan data existing.');
        }
        return redirect()->route('admin.registrations.show', $reg->id)->with('success', 'Pendaftaran berhasil ditambahkan.');
    }

    public function show(StudentRegistration $registration)
    {
        $this->checkGradeAccess($registration);
        $registration->load(['academicYear', 'grade.ageRule', 'campus', 'category', 'histories.changer', 'notes.admin', 'paidByUser', 'reregPaidByUser']);
        $reregConfig = \App\Models\ReregistrationFeeConfig::resolveFor($registration->grade_id, $registration->campus_id);
        return view('admin.registrations.show', ['reg' => $registration, 'reregConfig' => $reregConfig]);
    }

    public function validateAdmin(Request $request, StudentRegistration $registration)
    {
        $this->checkGradeAccess($registration);
        $data = $request->validate([
            'administrative_status' => ['required', 'in:Menunggu Validasi,Lolos Administrasi,Tidak Lolos Administrasi'],
            'observation_eligibility' => ['required', 'in:Belum Ditentukan,Layak Observasi,Tidak Layak Observasi'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $oldStatus = $registration->status;
        $registration->administrative_status = $data['administrative_status'];
        $registration->observation_eligibility = $data['observation_eligibility'];

        // Derive main status
        if ($data['administrative_status'] === 'Tidak Lolos Administrasi') {
            $registration->status = 'Tidak Lolos Administrasi';
        } elseif ($data['observation_eligibility'] === 'Tidak Layak Observasi') {
            $registration->status = 'Tidak Layak Observasi';
        } elseif ($data['observation_eligibility'] === 'Layak Observasi') {
            $registration->status = 'Layak Observasi';
        } elseif ($data['administrative_status'] === 'Lolos Administrasi') {
            $registration->status = 'Lolos Administrasi';
        } else {
            $registration->status = 'Menunggu Validasi';
        }
        $registration->save();

        if ($oldStatus !== $registration->status) {
            RegistrationStatusHistory::create([
                'registration_id' => $registration->id,
                'old_status' => $oldStatus,
                'new_status' => $registration->status,
                'changed_by' => auth()->id(),
                'note' => $data['note'] ?? null,
                'created_at' => now(),
            ]);
        }

        if (!empty($data['note'])) {
            RegistrationNote::create([
                'registration_id' => $registration->id,
                'admin_id' => auth()->id(),
                'note' => $data['note'],
                'note_type' => 'Validasi Administrasi',
            ]);
        }

        AuditLogger::log("Update validasi {$registration->registration_number} → {$registration->status}", $registration);
        return back()->with('success', 'Validasi berhasil disimpan.');
    }

    public function observation(Request $request, StudentRegistration $registration)
    {
        $this->checkGradeAccess($registration);
        $data = $request->validate([
            'observation_date' => ['required', 'date'],
            'observation_time' => ['required'],
            'observation_location' => ['required', 'string', 'max:191'],
            'observation_room' => ['nullable', 'string', 'max:100'],
            'observation_notes' => ['nullable', 'string', 'max:1000'],
            'wa_message' => ['nullable', 'string', 'max:2500'],
        ]);
        $oldStatus = $registration->status;
        $registration->fill(collect($data)->except('wa_message')->toArray());
        $registration->status = 'Dipanggil Observasi';
        $registration->save();

        RegistrationStatusHistory::create([
            'registration_id' => $registration->id,
            'old_status' => $oldStatus,
            'new_status' => 'Dipanggil Observasi',
            'changed_by' => auth()->id(),
            'note' => 'Jadwal observasi ditetapkan',
            'created_at' => now(),
        ]);
        AuditLogger::log("Jadwal observasi {$registration->registration_number}", $registration, collect($data)->except('wa_message')->toArray());

        // Auto WhatsApp notification (supports custom/edited WA message)
        $wa = app(\App\Services\WhatsappNotificationService::class)
            ->notifyObservationScheduled($registration, auth()->id(), $data['wa_message'] ?? null);

        return back()->with('success', 'Jadwal observasi tersimpan.')->with('wa', $wa);
    }

    public function observationResult(Request $request, StudentRegistration $registration)
    {
        $this->checkGradeAccess($registration);
        $data = $request->validate([
            'observation_result' => ['required', 'in:Lulus,Tidak Lulus'],
            'decision' => ['required', 'in:Belum,Diterima,Ditolak'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);
        $oldStatus = $registration->status;
        $registration->observation_result = $data['observation_result'];

        if ($data['observation_result'] === 'Lulus') {
            $registration->status = $data['decision'] === 'Diterima' ? 'Diterima'
                : ($data['decision'] === 'Ditolak' ? 'Ditolak' : 'Lulus Observasi');
        } else {
            $registration->status = $data['decision'] === 'Ditolak' ? 'Ditolak' : 'Tidak Lulus Observasi';
        }
        $registration->save();

        RegistrationStatusHistory::create([
            'registration_id' => $registration->id,
            'old_status' => $oldStatus,
            'new_status' => $registration->status,
            'changed_by' => auth()->id(),
            'note' => $data['note'] ?? null,
            'created_at' => now(),
        ]);
        if (!empty($data['note'])) {
            RegistrationNote::create([
                'registration_id' => $registration->id,
                'admin_id' => auth()->id(),
                'note' => $data['note'],
                'note_type' => 'Observasi',
            ]);
        }
        AuditLogger::log("Hasil observasi {$registration->registration_number} → {$registration->status}", $registration);
        return back()->with('success', 'Hasil observasi disimpan.');
    }

    public function destroy(StudentRegistration $registration)
    {
        $this->checkGradeAccess($registration);
        AuditLogger::log("Hapus pendaftaran {$registration->registration_number}", $registration);
        $registration->delete();
        return redirect()->route('admin.registrations.index')->with('success', 'Data dihapus.');
    }

    public function update(Request $request, StudentRegistration $registration)
    {
        $this->checkGradeAccess($registration);

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:191'],
            'nickname' => ['nullable', 'string', 'max:60'],
            'gender' => ['required', 'in:L,P'],
            'nisn' => ['nullable', 'string', 'max:30'],
            'birth_place' => ['required', 'string', 'max:100'],
            'family_status' => ['required', 'string', 'max:50'],
            'child_order' => ['required', 'integer', 'min:1', 'max:20'],
            'previous_school' => ['nullable', 'string', 'max:191'],
            'address' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'string', 'max:50'],
            'father_name' => ['required', 'string', 'max:191'],
            'father_job' => ['nullable', 'string', 'max:100'],
            'father_phone' => ['nullable', 'string', 'max:50'],
            'mother_name' => ['required', 'string', 'max:191'],
            'mother_job' => ['nullable', 'string', 'max:100'],
            'mother_phone' => ['nullable', 'string', 'max:50'],
            'grandfather_name' => ['nullable', 'string', 'max:191'],
        ]);

        $normalizedName = \App\Services\NameNormalizer::normalize($data['full_name']);
        $conflict = StudentRegistration::query()
            ->where('id', '!=', $registration->id)
            ->where('normalized_name', $normalizedName)
            ->whereDate('birth_date', $registration->birth_date)
            ->where('grade_id', $registration->grade_id)
            ->where('academic_year_id', $registration->academic_year_id)
            ->where('campus_id', $registration->campus_id)
            ->exists();

        if ($conflict) {
            return back()->with('error', 'Perubahan ditolak: Nama tersebut sudah terdaftar pada tanggal lahir, grade, tahun ajaran, dan kampus yang sama.');
        }

        $registration->fill($data);
        $registration->normalized_name = $normalizedName;
        $registration->save();

        // Sinkronkan data aman jika murid sudah masuk PORSIS
        $student = \App\Models\Student::where('student_registration_id', $registration->id)->first();
        if ($student) {
            $student->fill([
                'full_name' => $registration->full_name,
                'nickname' => $registration->nickname,
                'gender' => $registration->gender,
                'nisn' => $registration->nisn,
                'birth_place' => $registration->birth_place,
                'address' => $registration->address,
                'phone' => $registration->phone,
                'previous_school' => $registration->previous_school,
                'child_order' => $registration->child_order,
                'father_name' => $registration->father_name,
                'father_job' => $registration->father_job,
                'father_phone' => $registration->father_phone,
                'mother_name' => $registration->mother_name,
                'mother_job' => $registration->mother_job,
                'mother_phone' => $registration->mother_phone,
                'grandfather_name' => $registration->grandfather_name,
            ]);
            $student->save();
        }

        AuditLogger::log("Edit biodata aman pendaftaran {$registration->registration_number}", $registration, $data);

        return back()->with('success', "Data pendaftaran {$registration->registration_number} ({$registration->full_name}) berhasil diperbarui.");
    }

    public function importForm()
    {
        return view('admin.registrations.import');
    }

    public function importStore(Request $request, \App\Services\BatchRegistrationImporter $importer)
    {
        $request->validate(['csv' => ['required', 'file', 'mimes:csv,txt', 'max:5120']]);
        $user = auth()->user();
        $allowed = $user->isSuperAdmin() ? null : $user->accessibleGradeIds();
        $result = $importer->import($request->file('csv'), auth()->id(), $allowed);
        AuditLogger::log("Import batch pendaftaran: {$result['success']} sukses, {$result['failed']} gagal", null, ['result' => $result]);
        return back()->with('import_result', $result);
    }

    public function importTemplate(\App\Services\BatchRegistrationImporter $importer)
    {
        $headers = $importer->csvHeaderTemplate();
        $samples = [
            [
                '2026/2027', 'TK-A', 'KM 3', 'Siswa Baru',
                'Nur Aisyah', 'Aisyah', 'P', '', '', 'Palembang', '2022-05-10', 'Anak Kandung', '1',
                'Jl. Jend. Sudirman KM 3', '081234567890', '', 'Budi Santoso', 'Siti Aminah', 'Karto Wiryo',
                'Wiraswasta', 'IRT', '081200000001', '081200000002',
                '2026-10-15 10:00:00',
            ],
            [
                '2026/2027', 'SD', 'KM 7', 'Pindahan',
                'Ahmad Fauzan', 'Fauzan', 'L', '0123456789', 'Kelas 2', 'Palembang', '2019-03-25', 'Anak Kandung', '2',
                'Jl. Sukarela KM 7', '081298765432', 'TK Harapan', 'Rahmat Hidayat', 'Dewi Lestari', 'Hasan Basri',
                'PNS', 'Guru', '081300000001', '081300000002',
                '2026-10-16 11:30:00',
            ],
        ];
        return response()->streamDownload(function () use ($headers, $samples) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($samples as $s) {
                fputcsv($out, $s);
            }
            fclose($out);
        }, 'template_pormin_batch.csv', ['Content-Type' => 'text/csv']);
    }

    public function resendWhatsapp(Request $request, StudentRegistration $registration, \App\Services\WhatsappNotificationService $wa)
    {
        $this->checkGradeAccess($registration);
        abort_unless((bool) $registration->observation_date, 400, 'Jadwal observasi belum ditentukan.');
        $customMessage = $request->input('wa_message');
        $result = $wa->notifyObservationScheduled($registration, auth()->id(), $customMessage);
        return back()->with('wa', $result)->with('success', 'Notifikasi WA diproses.');
    }

    public function saveWaTemplate(Request $request)
    {
        $data = $request->validate([
            'wa_observation_template' => ['required', 'string', 'max:2500'],
        ]);

        \App\Models\InformationSetting::set('wa_observation_template', $data['wa_observation_template']);
        AuditLogger::log('Update template default pesan WhatsApp observasi');

        return back()->with('success', 'Template pesan WhatsApp default berhasil diperbarui.');
    }

    public function export(Request $request)
    {
        $user = auth()->user();
        $allowedGradeIds = $user->accessibleGradeIds();

        $q = StudentRegistration::query()->with(['grade', 'academicYear', 'campus']);

        if (!$user->isSuperAdmin()) {
            $q->whereIn('grade_id', $allowedGradeIds);
        }
        
        // Tangkap nilai filter
        $academicYearId = $request->query('academic_year_id');
        $gradeId = $request->query('grade_id');
        $status = $request->query('status');
        $campusId = $request->query('campus_id');

        if ($v = $academicYearId) $q->where('academic_year_id', $v);
        if ($v = $gradeId) {
            if ($user->isSuperAdmin() || in_array((int)$v, $allowedGradeIds)) {
                $q->where('grade_id', $v);
            }
        }
        if ($v = $status) $q->where('status', $v);
        if ($v = $campusId) $q->where('campus_id', $v);

        $rows = $q->orderBy('registration_number')->get();

        // 1. Ambil nama teks dari relasi untuk menyusun nama file
        $tahunName  = $academicYearId ? AcademicYear::find($academicYearId)?->name : 'semua-tahun';
        $gradeName  = $gradeId ? Grade::find($gradeId)?->code : 'semua-grade';
        $campusName = $campusId ? Campus::find($campusId)?->name : 'semua-kampus';

        // 2. Bersihkan karakter string agar aman jadi nama file (Contoh: "2027/2028" jadi "2027-2028")
        $tahunName  = Str::slug($tahunName ?? 'semua-tahun');
        $gradeName  = Str::slug($gradeName ?? 'semua-grade');
        $campusName = Str::slug($campusName ?? 'semua-kampus');

        // 3. Susun format nama file: pormin_tahunajaran_grade_kampus_tanggal.xlsx
        $filename = "pormin_{$tahunName}_{$gradeName}_{$campusName}_" . now()->format('YmdHis') . '.xlsx';

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Pendaftaran');

        $headers = ['No', 'No. Pendaftaran', 'Nama Anak', 'Grade', 'Tahun', 'Kampus', 'Tgl Lahir', 'Nama Ayah', 'Nama Ibu', 'HP', 'Status'];
        $sheet->fromArray($headers, null, 'A1');

        $sheet->getStyle('A1:K1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '6B2D8C'],
            ],
        ]);

        $rowNum = 2;
        foreach ($rows as $i => $r) {
            $sheet->setCellValue("A{$rowNum}", $i + 1);
            $sheet->setCellValueExplicit("B{$rowNum}", (string) $r->registration_number, DataType::TYPE_STRING);
            $sheet->setCellValue("C{$rowNum}", $r->full_name);
            $sheet->setCellValue("D{$rowNum}", $r->grade->code ?? '');
            $sheet->setCellValue("E{$rowNum}", $r->academicYear->name ?? '');
            $sheet->setCellValue("F{$rowNum}", $r->campus->name ?? '');
            $sheet->setCellValue("G{$rowNum}", $r->birth_date?->format('d-m-Y') ?? '');
            $sheet->setCellValue("H{$rowNum}", $r->father_name);
            $sheet->setCellValue("I{$rowNum}", $r->mother_name);
            $sheet->setCellValueExplicit("J{$rowNum}", (string) $r->phone, DataType::TYPE_STRING);
            $sheet->setCellValue("K{$rowNum}", $r->status);
            $rowNum++;
        }

        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function pdf(StudentRegistration $registration)
    {
        $this->checkGradeAccess($registration);
        return $this->pdfService->proof($registration)
            ->download("Bukti-Pendaftaran-{$registration->registration_number}.pdf");
    }

    public function observationLetter(StudentRegistration $registration)
    {
        $this->checkGradeAccess($registration);
        abort_unless((bool) $registration->observation_date, 404, 'Jadwal observasi belum ditentukan.');
        return $this->pdfService->observationLetter($registration)
            ->download("Surat-Observasi-{$registration->registration_number}.pdf");
    }

    public function observationResultLetter(StudentRegistration $registration)
    {
        $this->checkGradeAccess($registration);

        if ($registration->observation_result_file && \Illuminate\Support\Facades\Storage::disk('local')->exists($registration->observation_result_file)) {
            $ext = pathinfo($registration->observation_result_file, PATHINFO_EXTENSION) ?: 'pdf';
            return response()->download(
                \Illuminate\Support\Facades\Storage::disk('local')->path($registration->observation_result_file),
                "SK-Hasil-Observasi-{$registration->registration_number}.{$ext}"
            );
        }

        $hasResult = !empty($registration->observation_result)
            || in_array($registration->status, ['Lulus Observasi', 'Tidak Lulus Observasi', 'Diterima', 'Ditolak'], true);
        abort_unless($hasResult, 404, 'File SK hasil observasi belum diunggah.');

        return $this->pdfService->observationResult($registration)
            ->download("SK-Hasil-Observasi-{$registration->registration_number}.pdf");
    }

    public function uploadObservationResultFile(Request $request, StudentRegistration $registration)
    {
        $this->checkGradeAccess($registration);

        $request->validate([
            'sk_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'sk_file.required' => 'Pilih file scan/PDF SK hasil observasi terlebih dahulu.',
            'sk_file.mimes' => 'Format file SK harus PDF, JPG, JPEG, PNG, atau WebP.',
            'sk_file.max' => 'Ukuran file SK maksimal 5 MB.',
        ]);

        if ($registration->observation_result_file && \Illuminate\Support\Facades\Storage::disk('local')->exists($registration->observation_result_file)) {
            \Illuminate\Support\Facades\Storage::disk('local')->delete($registration->observation_result_file);
        }

        $file = $request->file('sk_file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
        $filename = 'sk-' . $registration->registration_number . '-' . time() . '.' . $ext;
        $path = $file->storeAs('sk-hasil', $filename, 'local');

        $registration->update([
            'observation_result_file' => $path,
            'observation_result_uploaded_at' => now(),
            'observation_result_uploaded_by' => auth()->id(),
        ]);

        RegistrationNote::create([
            'registration_id' => $registration->id,
            'admin_id' => auth()->id(),
            'note' => 'File scan/PDF SK Hasil Observasi diunggah (' . strtoupper($ext) . ').',
            'note_type' => 'SK Hasil Observasi',
        ]);

        AuditLogger::log("Upload file SK Hasil Observasi {$registration->registration_number}", $registration);

        return back()->with('success', "File SK Hasil Observasi {$registration->registration_number} berhasil diunggah dan siap diunduh oleh orang tua.");
    }

    public function deleteObservationResultFile(StudentRegistration $registration)
    {
        $this->checkGradeAccess($registration);

        if ($registration->observation_result_file && \Illuminate\Support\Facades\Storage::disk('local')->exists($registration->observation_result_file)) {
            \Illuminate\Support\Facades\Storage::disk('local')->delete($registration->observation_result_file);
        }

        $registration->update([
            'observation_result_file' => null,
            'observation_result_uploaded_at' => null,
            'observation_result_uploaded_by' => null,
        ]);

        AuditLogger::log("Hapus file SK Hasil Observasi {$registration->registration_number}", $registration);

        return back()->with('success', "File SK Hasil Observasi {$registration->registration_number} berhasil dihapus.");
    }

    public function updatePayment(Request $request, StudentRegistration $registration)
    {
        $this->checkGradeAccess($registration);

        $data = $request->validate([
            'action' => ['required', 'in:mark_paid,mark_unpaid'],
            'payment_amount' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'payment_note' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['action'] === 'mark_paid') {
            $amount = (int) ($data['payment_amount'] ?? 300000);
            $registration->update([
                'payment_status' => 'Lunas',
                'payment_amount' => $amount,
                'payment_method' => 'Cash',
                'paid_at' => now(),
                'paid_by' => auth()->id(),
                'payment_note' => $data['payment_note'] ?? null,
            ]);

            RegistrationNote::create([
                'registration_id' => $registration->id,
                'admin_id' => auth()->id(),
                'note' => 'Pembayaran Cash Rp ' . number_format($amount, 0, ',', '.') . ' ditandai Lunas.' . (!empty($data['payment_note']) ? ' Catatan: ' . $data['payment_note'] : ''),
                'note_type' => 'Pembayaran',
            ]);

            AuditLogger::log("Pembayaran Cash Lunas {$registration->registration_number} (Rp " . number_format($amount, 0, ',', '.') . ")", $registration);

            return back()->with('success', "Pembayaran pendaftaran {$registration->registration_number} ditandai LUNAS (Cash Rp " . number_format($amount, 0, ',', '.') . ').');
        }

        $registration->update([
            'payment_status' => 'Belum Bayar',
            'payment_method' => null,
            'paid_at' => null,
            'paid_by' => null,
            'payment_note' => $data['payment_note'] ?? null,
        ]);

        AuditLogger::log("Pembatalan status lunas {$registration->registration_number}", $registration);

        return back()->with('success', "Status pembayaran {$registration->registration_number} dikembalikan ke Belum Bayar.");
    }

    public function updateReregPayment(Request $request, StudentRegistration $registration)
    {
        $this->checkGradeAccess($registration);

        $data = $request->validate([
            'action' => ['required', 'in:mark_paid,mark_unpaid'],
            'rereg_payment_amount' => ['required_if:action,mark_paid', 'nullable', 'integer', 'min:0', 'max:500000000'],
            'rereg_bank_name' => ['nullable', 'string', 'max:100'],
            'rereg_account_number' => ['nullable', 'string', 'max:100'],
            'rereg_payment_note' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['action'] === 'mark_paid') {
            $amount = (int) $data['rereg_payment_amount'];
            $registration->update([
                'rereg_payment_status' => 'Lunas',
                'rereg_payment_amount' => $amount,
                'rereg_payment_method' => 'Transfer Bank',
                'rereg_bank_name' => $data['rereg_bank_name'] ?? null,
                'rereg_account_number' => $data['rereg_account_number'] ?? null,
                'rereg_paid_at' => now(),
                'rereg_paid_by' => auth()->id(),
                'rereg_payment_note' => $data['rereg_payment_note'] ?? null,
            ]);

            RegistrationNote::create([
                'registration_id' => $registration->id,
                'admin_id' => auth()->id(),
                'note' => 'Daftar Ulang (Transfer Bank) Rp ' . number_format($amount, 0, ',', '.')
                    . (!empty($data['rereg_bank_name']) ? ' ke ' . $data['rereg_bank_name'] : '')
                    . ' ditandai Lunas.'
                    . (!empty($data['rereg_payment_note']) ? ' Catatan: ' . $data['rereg_payment_note'] : ''),
                'note_type' => 'Pembayaran Daftar Ulang',
            ]);

            AuditLogger::log("Daftar Ulang Lunas {$registration->registration_number} (Rp " . number_format($amount, 0, ',', '.') . ")", $registration);

            return back()->with('success', "Pembayaran Daftar Ulang {$registration->registration_number} ditandai LUNAS (Rp " . number_format($amount, 0, ',', '.') . ').');
        }

        $registration->update([
            'rereg_payment_status' => 'Belum Bayar',
            'rereg_payment_method' => null,
            'rereg_paid_at' => null,
            'rereg_paid_by' => null,
            'rereg_payment_note' => $data['rereg_payment_note'] ?? null,
        ]);

        AuditLogger::log("Pembatalan status lunas daftar ulang {$registration->registration_number}", $registration);

        return back()->with('success', "Status Daftar Ulang {$registration->registration_number} dikembalikan ke Belum Bayar.");
    }

    public function saveReregConfig(Request $request)
    {
        $data = $request->validate([
            'id' => ['nullable', 'exists:reregistration_fee_configs,id'],
            'grade_id' => ['nullable', 'exists:grades,id'],
            'campus_id' => ['nullable', 'exists:campuses,id'],
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:100'],
            'account_holder' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'integer', 'min:0', 'max:500000000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'grade_id' => $data['grade_id'] ?: null,
            'campus_id' => $data['campus_id'] ?: null,
            'bank_name' => $data['bank_name'],
            'account_number' => $data['account_number'],
            'account_holder' => $data['account_holder'],
            'amount' => (int) $data['amount'],
            'is_active' => (bool) ($data['is_active'] ?? true),
        ];

        if (!empty($data['id'])) {
            $cfg = \App\Models\ReregistrationFeeConfig::findOrFail($data['id']);
            $cfg->update($payload);
        } else {
            $cfg = \App\Models\ReregistrationFeeConfig::create($payload);
        }

        AuditLogger::log('Simpan pengaturan rekening & nominal daftar ulang', $cfg, $payload);

        return back()->with('success', 'Pengaturan rekening & nominal Daftar Ulang berhasil disimpan.');
    }

    public function destroyReregConfig(\App\Models\ReregistrationFeeConfig $config)
    {
        $config->delete();
        AuditLogger::log('Hapus pengaturan rekening daftar ulang #' . $config->id);

        return back()->with('success', 'Pengaturan rekening Daftar Ulang berhasil dihapus.');
    }

    private function buildPaymentsQuery(Request $request)
    {
        $user = auth()->user();
        $allowedGradeIds = $user->accessibleGradeIds();

        $q = StudentRegistration::query()->with(['grade', 'academicYear', 'campus', 'paidByUser', 'reregPaidByUser']);

        if (!$user->isSuperAdmin()) {
            $q->whereIn('grade_id', $allowedGradeIds);
        }

        if ($v = trim((string) $request->query('search', ''))) {
            $q->where(function ($sub) use ($v) {
                $sub->where('registration_number', 'like', "%{$v}%")
                    ->orWhere('full_name', 'like', "%{$v}%")
                    ->orWhere('phone', 'like', "%{$v}%");
            });
        }

        if ($v = $request->query('academic_year_id')) {
            $q->where('academic_year_id', $v);
        }

        if ($v = $request->query('grade_id')) {
            if ($user->isSuperAdmin() || in_array((int) $v, $allowedGradeIds)) {
                $q->where('grade_id', $v);
            }
        }

        if ($v = $request->query('campus_id')) {
            $q->where('campus_id', $v);
        }

        if ($v = $request->query('payment_status')) {
            $q->where('payment_status', $v);
        }

        if ($v = $request->query('rereg_payment_status')) {
            $q->where('rereg_payment_status', $v);
        }

        if ($v = $request->query('date_from')) {
            $q->where(function ($sub) use ($v) {
                $sub->whereDate('paid_at', '>=', $v)
                    ->orWhereDate('rereg_paid_at', '>=', $v);
            });
        }

        if ($v = $request->query('date_to')) {
            $q->where(function ($sub) use ($v) {
                $sub->whereDate('paid_at', '<=', $v)
                    ->orWhereDate('rereg_paid_at', '<=', $v);
            });
        }

        return $q;
    }

    public function payments(Request $request)
    {
        $user = auth()->user();
        $baseQuery = $this->buildPaymentsQuery($request);

        $regCollected = (int) (clone $baseQuery)->where('payment_status', 'Lunas')->sum('payment_amount');
        $reregCollected = (int) (clone $baseQuery)->where('rereg_payment_status', 'Lunas')->sum('rereg_payment_amount');

        $summary = [
            'total_count' => (clone $baseQuery)->count(),
            'paid_count' => (clone $baseQuery)->where('payment_status', 'Lunas')->count(),
            'unpaid_count' => (clone $baseQuery)->where('payment_status', 'Belum Bayar')->count(),
            'total_collected' => $regCollected,
            'rereg_paid_count' => (clone $baseQuery)->where('rereg_payment_status', 'Lunas')->count(),
            'rereg_collected' => $reregCollected,
            'grand_total' => $regCollected + $reregCollected,
        ];

        $registrations = $baseQuery
            ->orderByRaw("CASE WHEN rereg_payment_status = 'Lunas' THEN 0 WHEN payment_status = 'Lunas' THEN 1 ELSE 2 END")
            ->latest('rereg_paid_at')
            ->latest('paid_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $filters = [
            'years' => AcademicYear::orderByDesc('start_year')->get(),
            'grades' => $user->accessibleGrades(onlyActive: false),
            'campuses' => Campus::orderBy('name')->get(),
        ];

        $reregConfigs = \App\Models\ReregistrationFeeConfig::with(['grade', 'campus'])
            ->orderBy('grade_id')
            ->orderBy('campus_id')
            ->get();

        return view('admin.payments.index', compact('registrations', 'summary', 'filters', 'reregConfigs'));
    }

    public function exportPayments(Request $request)
    {
        $rows = $this->buildPaymentsQuery($request)
            ->orderByRaw("CASE WHEN rereg_payment_status = 'Lunas' THEN 0 WHEN payment_status = 'Lunas' THEN 1 ELSE 2 END")
            ->latest('rereg_paid_at')
            ->latest('paid_at')
            ->latest('id')
            ->get();

        $filename = 'rekap_pembayaran_pormin_' . now()->format('Ymd_His') . '.xlsx';

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Pembayaran');

        $headers = [
            'No.', 'No. Pendaftaran', 'Nama Calon Murid', 'Grade', 'Tahun Ajaran', 'Kampus', 'Status Seleksi',
            'Status Pendaftaran (Cash)', 'Nominal Pendaftaran (Rp)', 'Tgl Bayar Pendaftaran', 'Penerima Pendaftaran',
            'Status Daftar Ulang (TF)', 'Nominal Daftar Ulang (Rp)', 'Bank Tujuan', 'Tgl Bayar Daftar Ulang', 'Verifikator Daftar Ulang', 'Catatan',
        ];
        foreach ($headers as $colIndex => $title) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);
            $sheet->setCellValue("{$colLetter}1", $title);
        }
        $sheet->getStyle('A1:Q1')->getFont()->setBold(true);

        $rowNum = 2;
        $totalReg = 0;
        $totalRereg = 0;
        foreach ($rows as $i => $r) {
            $isRegPaid = $r->payment_status === 'Lunas';
            $regAmount = $isRegPaid ? (int) ($r->payment_amount ?: 300000) : 0;
            if ($isRegPaid) {
                $totalReg += $regAmount;
            }

            $isReregPaid = $r->rereg_payment_status === 'Lunas';
            $reregAmount = $isReregPaid ? (int) ($r->rereg_payment_amount ?? 0) : 0;
            if ($isReregPaid) {
                $totalRereg += $reregAmount;
            }

            $sheet->setCellValue("A{$rowNum}", $i + 1);
            $sheet->setCellValueExplicit("B{$rowNum}", (string) $r->registration_number, DataType::TYPE_STRING);
            $sheet->setCellValue("C{$rowNum}", $r->full_name);
            $sheet->setCellValue("D{$rowNum}", $r->grade->code ?? '');
            $sheet->setCellValue("E{$rowNum}", $r->academicYear->name ?? '');
            $sheet->setCellValue("F{$rowNum}", $r->campus->name ?? '');
            $sheet->setCellValue("G{$rowNum}", $r->status ?? '');
            $sheet->setCellValue("H{$rowNum}", $r->payment_status ?? 'Belum Bayar');
            $sheet->setCellValue("I{$rowNum}", $regAmount);
            $sheet->setCellValue("J{$rowNum}", $r->paid_at ? $r->paid_at->format('d-m-Y H:i') : '-');
            $sheet->setCellValue("K{$rowNum}", $r->paidByUser->name ?? '-');
            $sheet->setCellValue("L{$rowNum}", $r->rereg_payment_status ?? 'Belum Bayar');
            $sheet->setCellValue("M{$rowNum}", $reregAmount);
            $sheet->setCellValue("N{$rowNum}", trim(($r->rereg_bank_name ?? '') . ($r->rereg_account_number ? ' - ' . $r->rereg_account_number : '')) ?: '-');
            $sheet->setCellValue("O{$rowNum}", $r->rereg_paid_at ? $r->rereg_paid_at->format('d-m-Y H:i') : '-');
            $sheet->setCellValue("P{$rowNum}", $r->reregPaidByUser->name ?? '-');
            $sheet->setCellValue("Q{$rowNum}", trim(($r->payment_note ?? '') . ($r->rereg_payment_note ? ' | DU: ' . $r->rereg_payment_note : '')));
            $rowNum++;
        }

        // Baris Total
        $sheet->setCellValue("H{$rowNum}", 'TOTAL PENDAFTARAN');
        $sheet->setCellValue("I{$rowNum}", $totalReg);
        $sheet->setCellValue("L{$rowNum}", 'TOTAL DAFTAR ULANG');
        $sheet->setCellValue("M{$rowNum}", $totalRereg);
        $sheet->setCellValue("O{$rowNum}", 'GRAND TOTAL');
        $sheet->setCellValue("P{$rowNum}", $totalReg + $totalRereg);
        $sheet->getStyle("H{$rowNum}:P{$rowNum}")->getFont()->setBold(true);

        foreach (range('A', 'Q') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
