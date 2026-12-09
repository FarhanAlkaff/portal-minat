<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Grade;
use App\Models\InformationSetting;
use App\Models\StudentCategory;
use App\Models\StudentRegistration;
use App\Services\AgeValidationService;
use App\Services\NameNormalizer;
use App\Services\PdfService;
use App\Services\RegistrationService;
use App\Http\Requests\StoreRegistrationRequest;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function __construct(
        private RegistrationService $registrationService,
        private AgeValidationService $ageService,
        private PdfService $pdfService,
    ) {
    }

    public function landing()
    {
        $grades = Grade::with('ageRule')->where('is_active', true)->orderBy('sort_order')->get();
        $years = AcademicYear::orderByDesc('start_year')->get();
        $activeYear = AcademicYear::active();
        $settings = InformationSetting::pluck('value', 'key');
        $sliders = \App\Models\LandingSlider::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        return view('landing', compact('grades', 'years', 'activeYear', 'settings', 'sliders'));
    }

    public function info(string $section)
    {
        $settings = InformationSetting::pluck('value', 'key');
        $sections = [
            'persyaratan' => ['title' => 'Persyaratan Pendaftaran', 'key' => 'info_persyaratan'],
            'alur-pendaftaran' => ['title' => 'Alur Pendaftaran', 'key' => 'info_alur'],
            'jadwal' => ['title' => 'Jadwal Pendaftaran', 'key' => 'info_jadwal'],
            'faq' => ['title' => 'Pertanyaan Umum (FAQ)', 'key' => 'info_faq'],
        ];
        abort_unless(isset($sections[$section]), 404);
        $current = $sections[$section];

        if ($section === 'faq') {
            $faqs = \App\Models\Faq::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
            $groupedFaqs = $faqs->groupBy('category');
            return view('faq', compact('current', 'faqs', 'groupedFaqs', 'settings'));
        }

        if ($section === 'persyaratan') {
            $defaultPgtk = "Membayar Uang Pendaftaran Sebesar Rp.300.000,-*\nMengisi Formulir Pendaftaran*\nMenyerahkan Fotocopy Akta Kelahiran Sebanyak 2(Dua) lembar, dan Memperlihatkan Akta Kelahiran yang Asli*\nMenyerahkan Pas Foto Berwarna Ukuran 3 X 4 Sebanyak 5 Lembar*\nMenyerahkan Fotocopy KTP Ayah & Ibu Sebanyak 2(Dua) Lembar*\nMenyerahkan Fotocopy KK Sebanyak 2(dua) Lembar*";
            $defaultSd = "Membayar Uang Pendaftaran Sebesar Rp.300.000,-*\nMengisi Formulir Pendaftaran*\nMenyerahkan Fotocopy Akta Kelahiran Sebanyak 2(Dua) lembar, dan Memperlihatkan Akta Kelahiran yang Asli*\nFotocopy Raport TK B Bagi Murid TK yang Telah di Legalisir\nMenyerahkan Pas Foto Berwarna Ukuran 3 X 4 Sebanyak 5 Lembar*\nMenyerahkan Fotocopy KTP Ayah & Ibu Sebanyak 2(Dua) Lembar*\nMenyerahkan Fotocopy KK Sebanyak 2(dua) Lembar*";
            $defaultSmp = "Membayar Uang Pendaftaran Sebesar Rp.300.000,-*\nMengisi Formulir Pendaftaran*\nMenyerahkan Fotocopy Akta Kelahiran Sebanyak 2(Dua) lembar, dan Memperlihatkan Akta Kelahiran yang Asli*\nFotocopy SKHUN (Syarat Keterangan Hasil Ujian Nasional) 2(Dua) Lembar\nFotocopy Ijazah SD/MI, 2(Dua) Lembar yang Telah di Legalisir\nFotocopy Nilai Rapor Kelas IV, V, dan VI SD/MI (Semester 1 dan 2), 1 (Satu) Rangkap yang Telah di Legalisir\nMenyerahkan Pas Foto (Berwarna Terbaru) Ukuran 3 X 4 Sebanyak 5 Lembar*\nMenyerahkan Fotocopy KTP Ayah & Ibu Sebanyak 2(Dua) Lembar*\nMenyerahkan Fotocopy Kartu Keluarga (KK) Sebanyak 2(dua) Lembar*\nNISN, Wajib diisi*";
            $defaultSma = "Membayar Uang Pendaftaran Sebesar Rp.300.000,-*\nMengisi Formulir Pendaftaran*\nMenyerahkan Fotocopy Akta Kelahiran Sebanyak 2(Dua) lembar, dan Memperlihatkan Akta Kelahiran yang Asli*\nFotocopy SKL / Ijazah SMP/MTs yang Telah di Legalisir 2(Dua) Lembar\nFotocopy Nilai Rapor SMP/MTs Lengkap yang Telah di Legalisir 2(Dua) Lembar\nMenyerahkan Pas Foto (Berwarna Terbaru) Ukuran 3 X 4 Sebanyak 5 Lembar*\nMenyerahkan Fotocopy KTP Ayah & Ibu Sebanyak 2(Dua) Lembar*\nMenyerahkan Fotocopy Kartu Keluarga (KK) Sebanyak 2(dua) Lembar*\nNISN, Wajib diisi*";

            $parseItems = function (?string $raw) {
                if (!$raw)
                    return [];
                return array_values(array_filter(array_map('trim', explode("\n", $raw))));
            };

            $requirements = [
                'pgtk' => [
                    'id' => 'pgtk',
                    'title' => 'PG-TK Islam Al-Azhar Cairo Palembang',
                    'grade_label' => 'Playgroup, TK-A & TK-B',
                    'badge' => 'Jenjang Usia 2 - 5 Tahun',
                    'icon' => 'bi-stars',
                    'color' => '#6B2D8C',
                    'bg_light' => '#FAF5FF',
                    'border_color' => '#E9D8FD',
                    'is_active' => (bool) ($settings['req_pgtk_active'] ?? 1),
                    'items' => $parseItems($settings['req_pgtk'] ?? $defaultPgtk),
                ],
                'sd' => [
                    'id' => 'sd',
                    'title' => 'SD Islam Al-Azhar Cairo Palembang',
                    'grade_label' => 'Sekolah Dasar (Kelas 1 - 6)',
                    'badge' => 'Jenjang Usia Min. 6 Tahun',
                    'icon' => 'bi-book-half',
                    'color' => '#0F766E',
                    'bg_light' => '#F0FDFA',
                    'border_color' => '#CCFBF1',
                    'is_active' => (bool) ($settings['req_sd_active'] ?? 1),
                    'items' => $parseItems($settings['req_sd'] ?? $defaultSd),
                ],
                'smp' => [
                    'id' => 'smp',
                    'title' => 'SMP Islam Al-Azhar Cairo Palembang',
                    'grade_label' => 'Sekolah Menengah Pertama (Kelas 7 - 9)',
                    'badge' => 'Lulusan SD / MI Sederajat',
                    'icon' => 'bi-mortarboard-fill',
                    'color' => '#1D4ED8',
                    'bg_light' => '#EFF6FF',
                    'border_color' => '#DBEAFE',
                    'is_active' => (bool) ($settings['req_smp_active'] ?? 1),
                    'items' => $parseItems($settings['req_smp'] ?? $defaultSmp),
                ],
                'sma' => [
                    'id' => 'sma',
                    'title' => 'SMA Islam Al-Azhar Cairo Palembang',
                    'grade_label' => 'Sekolah Menengah Atas (Kelas 10 - 12)',
                    'badge' => 'Lulusan SMP / MTs Sederajat',
                    'icon' => 'bi-award-fill',
                    'color' => '#B45309',
                    'bg_light' => '#FFFBEB',
                    'border_color' => '#FEF3C7',
                    'is_active' => (bool) ($settings['req_sma_active'] ?? 0),
                    'items' => $parseItems($settings['req_sma'] ?? $defaultSma),
                ],
            ];

            $activeRequirements = array_filter($requirements, fn($r) => !empty($r['is_active']));

            return view('requirements', [
                'current' => $current,
                'requirements' => $activeRequirements,
                'settings' => $settings,
            ]);
        }

        if ($section === 'alur-pendaftaran') {
            $steps = [
                [
                    'step' => 1,
                    'title' => 'Pilih Tahun Ajaran & Grade',
                    'icon' => 'bi-calendar2-range-fill',
                    'tag' => 'Tahap 1',
                    'desc' => 'Tentukan tahun ajaran aktif dan pilih jenjang pendidikan (PG, TK-A, TK-B, SD, SMP, SMA) yang dituju calon murid.',
                    'action_label' => 'Mulai Daftar',
                    'action_url' => route('registration.create'),
                    'badge_color' => '#F3E8FF',
                    'text_color' => '#6B2D8C',
                ],
                [
                    'step' => 2,
                    'title' => 'Isi Formulir Online / Jalur Alumni',
                    'icon' => 'bi-pencil-square',
                    'tag' => 'Tahap 2',
                    'desc' => 'Lengkapi biodata calon murid, data orang tua/wali, serta nomor WhatsApp aktif. Khusus alumni Al-Azhar Cairo, cukup gunakan Jalur Alumni dengan NIS PORSIS.',
                    'action_label' => 'Jalur Alumni',
                    'action_url' => route('registration.alumni'),
                    'badge_color' => '#EFF6FF',
                    'text_color' => '#1D4ED8',
                ],
                [
                    'step' => 3,
                    'title' => 'Validasi Usia & Kampus Otomatis',
                    'icon' => 'bi-cpu-fill',
                    'tag' => 'Tahap 3',
                    'desc' => 'Sistem PORMIN memvalidasi usia ananda per 1 Juli sesuai ketentuan grade serta memastikan pendaftaran terpisah rapi per kampus yang dipilih.',
                    'action_label' => 'Cek Aturan Usia',
                    'action_url' => route('info.persyaratan'),
                    'badge_color' => '#FEF3C7',
                    'text_color' => '#B45309',
                ],
                [
                    'step' => 4,
                    'title' => 'Konfirmasi & Submit Pendaftaran',
                    'icon' => 'bi-send-check-fill',
                    'tag' => 'Tahap 4',
                    'desc' => 'Tinjau kembali seluruh rincian biodata anak sebelum melakukan submit formulir ke sistem penerimaan murid baru.',
                    'action_label' => null,
                    'action_url' => null,
                    'badge_color' => '#F0FDF4',
                    'text_color' => '#15803D',
                ],
                [
                    'step' => 5,
                    'title' => 'Unduh Bukti Pendaftaran Resmi',
                    'icon' => 'bi-file-earmark-pdf-fill',
                    'tag' => 'Tahap 5',
                    'desc' => 'Dapatkan Nomor Pendaftaran resmi dan unduh dokumen Bukti Pendaftaran format PDF yang dilengkapi kode verifikasi.',
                    'action_label' => 'Cek Status Pendaftaran',
                    'action_url' => route('registration.check'),
                    'badge_color' => '#FAF5FF',
                    'text_color' => '#7C3AED',
                ],
                [
                    'step' => 6,
                    'title' => 'Validasi Berkas & Bayar Pendaftaran',
                    'icon' => 'bi-cash-coin',
                    'tag' => 'Tahap 6',
                    'desc' => 'Orang tua membayar uang pendaftaran Cash Rp 300.000 ke panitia/kasir sekolah, sementara panitia memvalidasi data administrasi calon murid.',
                    'action_label' => null,
                    'action_url' => null,
                    'badge_color' => '#FFF1F2',
                    'text_color' => '#BE123C',
                ],
                [
                    'step' => 7,
                    'title' => 'Panggilan Observasi Calon Murid',
                    'icon' => 'bi-calendar-event-fill',
                    'tag' => 'Tahap 7',
                    'desc' => 'Orang tua menerima jadwal observasi tatap muka melalui pesan WhatsApp resmi dan dapat mengunduh Surat Undangan dari web.',
                    'action_label' => 'Persyaratan Berkas',
                    'action_url' => route('info.persyaratan'),
                    'badge_color' => '#F0FDFA',
                    'text_color' => '#0F766E',
                ],
                [
                    'step' => 8,
                    'title' => 'SK Hasil, Daftar Ulang & PORSIS',
                    'icon' => 'bi-patch-check-fill',
                    'tag' => 'Tahap 8',
                    'desc' => 'Unduh SK Hasil Observasi di portal Cek Pendaftaran. Jika diterima, selesaikan Daftar Ulang (Transfer Bank) dan lengkapi Biodata PORSIS.',
                    'action_label' => 'Cek Hasil',
                    'action_url' => route('registration.check'),
                    'badge_color' => '#FEF9C3',
                    'text_color' => '#854D0E',
                ],
            ];

            return view('flow', compact('current', 'steps', 'settings'));
        }

        if ($section === 'jadwal') {
            $activeYear = AcademicYear::active();
            $rawSchedule = $settings['info_jadwal'] ?? "Gelombang 1: 1 Januari - 31 Maret\nGelombang 2: 1 April - 30 Juni\nObservasi: sesuai jadwal panggilan sekolah";

            $lines = array_values(array_filter(array_map('trim', explode("\n", (string) $rawSchedule))));
            $schedules = [];
            $extraNotes = [];

            foreach ($lines as $line) {
                if (str_contains($line, ':')) {
                    [$titlePart, $datePart] = explode(':', $line, 2);
                    $title = trim($titlePart);
                    $date = trim($datePart);
                    $lowerTitle = strtolower($title);

                    if (str_contains($lowerTitle, '1') || str_contains($lowerTitle, 'satu') || str_contains($lowerTitle, 'utama')) {
                        $badge = 'Gelombang Utama';
                        $icon = 'bi-calendar-check-fill';
                        $color = '#6B2D8C';
                        $bg = '#FAF5FF';
                        $border = '#E9D8FD';
                        $desc = 'Pendaftaran online tahap awal dan pengumpulan kelengkapan dokumen berkas.';
                        $action = ['label' => 'Mulai Daftar', 'url' => route('registration.create')];
                    } elseif (str_contains($lowerTitle, '2') || str_contains($lowerTitle, 'dua') || str_contains($lowerTitle, 'lanjutan')) {
                        $badge = 'Gelombang Lanjutan';
                        $icon = 'bi-calendar2-week-fill';
                        $color = '#0284C7';
                        $bg = '#F0F9FF';
                        $border = '#BAE6FD';
                        $desc = 'Pendaftaran reguler yang dibuka selama sisa kuota murid baru masih tersedia.';
                        $action = ['label' => 'Mulai Daftar', 'url' => route('registration.create')];
                    } elseif (str_contains($lowerTitle, 'observasi') || str_contains($lowerTitle, 'tes') || str_contains($lowerTitle, 'wawancara')) {
                        $badge = 'Tatap Muka di Sekolah';
                        $icon = 'bi-person-badge-fill';
                        $color = '#D97706';
                        $bg = '#FFFBEB';
                        $border = '#FDE68A';
                        $desc = 'Observasi pemetaan potensi calon murid dan wawancara orang tua/wali.';
                        $action = ['label' => 'Lihat Alur PPDB', 'url' => route('info.alur')];
                    } elseif (str_contains($lowerTitle, 'pengumuman') || str_contains($lowerTitle, 'hasil')) {
                        $badge = 'Hasil Seleksi';
                        $icon = 'bi-patch-check-fill';
                        $color = '#059669';
                        $bg = '#ECFDF5';
                        $border = '#A7F3D0';
                        $desc = 'Penerbitan surat kelulusan resmi via portal web PORMIN dan WhatsApp panitia.';
                        $action = ['label' => 'Cek Status', 'url' => route('registration.check')];
                    } else {
                        $badge = 'Agenda Penting';
                        $icon = 'bi-calendar-event-fill';
                        $color = '#4B5563';
                        $bg = '#F9FAFB';
                        $border = '#E5E7EB';
                        $desc = 'Rangkaian tahapan penerimaan calon murid baru Al-Azhar Cairo Palembang.';
                        $action = null;
                    }

                    $schedules[] = [
                        'step_num' => count($schedules) + 1,
                        'title' => $title,
                        'date' => $date,
                        'badge' => $badge,
                        'icon' => $icon,
                        'color' => $color,
                        'bg' => $bg,
                        'border' => $border,
                        'desc' => $desc,
                        'action' => $action,
                    ];
                } else {
                    $extraNotes[] = $line;
                }
            }

            return view('schedule', compact('current', 'schedules', 'extraNotes', 'activeYear', 'settings'));
        }

        return view('info', ['title' => $current['title'], 'content' => $settings[$current['key']] ?? '']);
    }

    public function create(Request $request)
    {
        $grades = Grade::with('ageRule')->where('is_active', true)->orderBy('sort_order')->get();
        $years = AcademicYear::orderByDesc('start_year')->get();
        $campuses = Campus::where('is_active', true)->get();
        $categories = StudentCategory::where('is_active', true)->get();

        return view('registration.create', [
            'grades' => $grades,
            'years' => $years,
            'campuses' => $campuses,
            'categories' => $categories,
            'preselectedGrade' => $request->query('grade'),
            'preselectedYear' => $request->query('year'),
        ]);
    }

    public function validateAge(Request $request)
    {
        $data = $request->validate([
            'birth_date' => ['required', 'date'],
            'grade_id' => ['required', 'exists:grades,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
        ]);
        $year = AcademicYear::findOrFail($data['academic_year_id']);
        $grade = Grade::with('ageRule')->findOrFail($data['grade_id']);
        return response()->json($this->ageService->evaluate($data['birth_date'], $year, $grade));
    }

    public function checkDuplicate(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string'],
            'birth_date' => ['required', 'date'],
            'grade_id' => ['required', 'exists:grades,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
        ]);
        $normalized = NameNormalizer::normalize($data['full_name']);
        $existing = StudentRegistration::where('normalized_name', $normalized)
            ->whereDate('birth_date', $data['birth_date'])
            ->where('grade_id', $data['grade_id'])
            ->where('academic_year_id', $data['academic_year_id'])
            ->first();
        if ($existing) {
            return response()->json([
                'exists' => true,
                'registration_number' => $existing->registration_number,
                'status' => $existing->status,
                'view_url' => route('registration.result', $existing->registration_number),
            ]);
        }
        return response()->json(['exists' => false]);
    }

    public function store(StoreRegistrationRequest $request)
    {
        try {
            $result = $this->registrationService->register($request->validated());
        } catch (\RuntimeException $e) {
            return back()->withErrors(['age' => $e->getMessage()])->withInput();
        } catch (\Illuminate\Database\QueryException $e) {
            // Unique index violation fallback (race condition)
            if ($e->getCode() === '23000') {
                $normalized = NameNormalizer::normalize($request->input('full_name'));
                $existing = StudentRegistration::where('normalized_name', $normalized)
                    ->whereDate('birth_date', $request->input('birth_date'))
                    ->where('grade_id', $request->input('grade_id'))
                    ->where('academic_year_id', $request->input('academic_year_id'))
                    ->first();
                if ($existing) {
                    $this->grantRegistrationAccess($existing->registration_number);
                    return redirect()->route('registration.result', $existing->registration_number)
                        ->with('duplicate', true);
                }
            }
            throw $e;
        }

        $reg = $result['registration'];
        $this->grantRegistrationAccess($reg->registration_number);
        if ($result['status'] === 'duplicate') {
            return redirect()->route('registration.result', $reg->registration_number)->with('duplicate', true);
        }
        return redirect()->route('registration.result', $reg->registration_number)->with('success', true);
    }

    public function alumniForm()
    {
        return view('registration.alumni', [
            'grades' => Grade::where('is_active', true)->with('ageRule')->orderBy('sort_order')->get(),
            'years' => AcademicYear::orderByDesc('start_year')->get(),
            'campuses' => Campus::where('is_active', true)->get(),
            'student' => null,
        ]);
    }

    public function alumniLookup(Request $request)
    {
        $data = $request->validate([
            'nis' => ['required', 'string', 'max:50'],
            'birth_date' => ['required', 'date'],
        ], [
            'nis.required' => 'Nomor Induk Siswa (NIS) wajib diisi.',
            'birth_date.required' => 'Tanggal lahir anak wajib diisi.',
        ]);

        $student = \App\Models\Student::with('grade')
            ->where('student_number', trim($data['nis']))
            ->first();

        if (!$student || $student->birth_date?->format('Y-m-d') !== $data['birth_date']) {
            return back()->withInput()->withErrors([
                'nis' => 'Data siswa PORSIS dengan NIS dan tanggal lahir tersebut tidak ditemukan.',
            ]);
        }

        return view('registration.alumni', [
            'grades' => Grade::where('is_active', true)->with('ageRule')->orderBy('sort_order')->get(),
            'years' => AcademicYear::orderByDesc('start_year')->get(),
            'campuses' => Campus::where('is_active', true)->get(),
            'student' => $student,
        ]);
    }

    public function alumniStore(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'nis' => ['required', 'string', 'max:50'],
            'birth_date' => ['required', 'date'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'grade_id' => ['required', 'exists:grades,id'],
            'campus_id' => ['required', 'exists:campuses,id'],
            'agreement' => ['accepted'],
        ]);

        $student = \App\Models\Student::with(['grade', 'registration'])
            ->where('id', $data['student_id'])
            ->where('student_number', trim($data['nis']))
            ->firstOrFail();

        abort_unless($student->birth_date?->format('Y-m-d') === $data['birth_date'], 404);

        try {
            $result = $this->registrationService->registerFromAlumni($student, $data);
        } catch (\RuntimeException $e) {
            return redirect()->route('registration.alumni')
                ->withErrors(['age' => $e->getMessage()]);
        }

        $reg = $result['registration'];
        $this->grantRegistrationAccess($reg->registration_number);

        if ($result['status'] === 'duplicate') {
            return redirect()->route('registration.result', $reg->registration_number)
                ->with('duplicate', true);
        }

        return redirect()->route('registration.result', $reg->registration_number)
            ->with('success', 'Pendaftaran Jalur Alumni berhasil! Data ditarik otomatis dari PORSIS dan ananda langsung siap dijadwalkan observasi.');
    }

    private function isRegistrationVerified(string $number): bool
    {
        $verified = session("verified_registration_{$number}");
        if (!$verified) {
            return false;
        }

        if (is_numeric($verified) && now()->timestamp > $verified) {
            session()->forget("verified_registration_{$number}");
            return false;
        }

        return true;
    }

    private function grantRegistrationAccess(string $number): void
    {
        session()->put("verified_registration_{$number}", now()->addHours(2)->timestamp);
    }

    public function result(string $number)
    {
        if (!$this->isRegistrationVerified($number)) {
            return redirect()->route('registration.check', ['number' => $number])
                ->with('error', 'Akses langsung dibatasi demi privasi calon murid. Silakan verifikasi data dengan memasukkan tanggal lahir.');
        }

        $reg = StudentRegistration::with(['academicYear', 'grade', 'campus', 'category', 'histories.changer'])
            ->where('registration_number', $number)
            ->latest('id')
            ->firstOrFail();
        return view('registration.result', compact('reg'));
    }

    public function check(Request $request)
    {
        $found = null;
        $error = null;
        $matches = collect();

        if ($request->isMethod('post')) {
            $request->validate([
                'registration_number' => ['required', 'string'],
                'birth_date' => ['required', 'date'],
            ], [
                'registration_number.required' => 'Nama calon murid atau nomor pendaftaran wajib diisi.',
                'birth_date.required' => 'Tanggal lahir calon murid wajib diisi.',
                'birth_date.date' => 'Format tanggal lahir tidak valid.',
            ]);

            $keyword = trim((string) $request->input('registration_number'));
            $birthDate = $request->input('birth_date');
            $normalizedKeyword = NameNormalizer::normalize($keyword);
            $cleanPhone = preg_replace('/[^0-9]/', '', $keyword);

            // Pencarian cerdas: Tanggal lahir + (Nama Calon Murid / Nomor Pendaftaran / No. HP)
            $results = StudentRegistration::with(['academicYear', 'grade', 'campus', 'category'])
                ->whereDate('birth_date', $birthDate)
                ->where(function ($q) use ($keyword, $normalizedKeyword, $cleanPhone) {
                    $q->where('registration_number', $keyword)
                        ->orWhere('normalized_name', 'LIKE', '%' . $normalizedKeyword . '%')
                        ->orWhere('full_name', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('nickname', 'LIKE', '%' . $keyword . '%');

                    if (strlen($cleanPhone) >= 6) {
                        $q->orWhere('phone', 'LIKE', '%' . $cleanPhone . '%')
                            ->orWhere('father_phone', 'LIKE', '%' . $cleanPhone . '%')
                            ->orWhere('mother_phone', 'LIKE', '%' . $cleanPhone . '%');
                    }
                })
                ->latest('id')
                ->get();

            if ($results->count() === 1) {
                $target = $results->first();
                $this->grantRegistrationAccess($target->registration_number);

                $redirectTo = $request->input('redirect_to');
                if ($redirectTo === 'porsis' && $target->status === 'Diterima') {
                    return redirect()->route('porsis.form', $target->registration_number);
                } elseif ($redirectTo === 'porsis_show' && $target->status === 'Diterima') {
                    return redirect()->route('porsis.show', $target->registration_number);
                }

                return redirect()->route('registration.result', $target->registration_number);
            } elseif ($results->count() > 1) {
                foreach ($results as $m) {
                    $this->grantRegistrationAccess($m->registration_number);
                }
                $matches = $results;
            } else {
                $error = 'Data pendaftaran tidak ditemukan. Pastikan Nama Calon Murid (atau Nomor Pendaftaran) dan Tanggal Lahir sudah sesuai.';
            }
        }

        return view('registration.check', compact('found', 'error', 'matches'));
    }

    public function verify(string $token)
    {
        $reg = StudentRegistration::with(['academicYear', 'grade'])
            ->where('verification_token', $token)
            ->firstOrFail();
        return view('registration.verify', compact('reg'));
    }

    public function pdf(string $number)
    {
        if (!$this->isRegistrationVerified($number)) {
            return redirect()->route('registration.check', ['number' => $number])
                ->with('error', 'Akses unduh bukti pendaftaran dibatasi. Silakan lakukan verifikasi data terlebih dahulu.');
        }

        $reg = StudentRegistration::where('registration_number', $number)->latest('id')->firstOrFail();
        return $this->pdfService->proof($reg)
            ->download("Bukti-Pendaftaran-{$reg->registration_number}.pdf");
    }

    public function observationLetter(string $number)
    {
        if (!$this->isRegistrationVerified($number)) {
            return redirect()->route('registration.check', ['number' => $number])
                ->with('error', 'Akses unduh surat observasi dibatasi. Silakan lakukan verifikasi data terlebih dahulu.');
        }

        $reg = StudentRegistration::where('registration_number', $number)->latest('id')->firstOrFail();
        abort_unless((bool) $reg->observation_date, 404, 'Jadwal observasi belum ditentukan.');
        return $this->pdfService->observationLetter($reg)
            ->download("Surat-Observasi-{$reg->registration_number}.pdf");
    }

    public function observationResultLetter(string $number)
    {
        if (!$this->isRegistrationVerified($number)) {
            return redirect()->route('registration.check', ['number' => $number])
                ->with('error', 'Akses unduh SK hasil observasi dibatasi. Silakan lakukan verifikasi data terlebih dahulu.');
        }

        $reg = StudentRegistration::where('registration_number', $number)->latest('id')->firstOrFail();

        if ($reg->observation_result_file && \Illuminate\Support\Facades\Storage::disk('local')->exists($reg->observation_result_file)) {
            $ext = pathinfo($reg->observation_result_file, PATHINFO_EXTENSION) ?: 'pdf';
            return response()->download(
                \Illuminate\Support\Facades\Storage::disk('local')->path($reg->observation_result_file),
                "SK-Hasil-Observasi-{$reg->registration_number}.{$ext}"
            );
        }

        return redirect()->route('registration.result', $reg->registration_number)
            ->with('error', 'File SK hasil observasi belum diunggah oleh panitia.');
    }
}
