@extends('layouts.admin')
@section('title', 'Detail Pendaftaran '.$reg->registration_number)
@section('content')

@php
    $waService = app(\App\Services\WhatsappNotificationService::class);
    $waTemplate = $waService->getObservationTemplate();
    $composedWaMessage = $waService->composeObservationMessage($reg);

    $st = $reg->status;
    $adminSt = $reg->administrative_status;
    $obsDate = $reg->observation_date;
    $obsResult = $reg->observation_result;

    // Stage 1: Pendaftaran selalu selesai
    $s1_done = true;

    // Stage 2: Administrasi
    $s2_done = in_array($st, ['Lolos Administrasi', 'Layak Observasi', 'Dipanggil Observasi', 'Observasi Selesai', 'Lulus Observasi', 'Tidak Lulus Observasi', 'Diterima', 'Ditolak']) || $adminSt === 'Lolos Administrasi';
    $s2_active = in_array($st, ['Terdaftar', 'Menunggu Validasi']) && !$s2_done;

    // Stage 3: Observasi (jika status masih Dipanggil Observasi, tampilkan Terjadwal, bukan Selesai)
    $s3_done = in_array($st, ['Observasi Selesai', 'Lulus Observasi', 'Tidak Lulus Observasi', 'Diterima', 'Ditolak'])
        || (!empty($obsResult) && $st !== 'Dipanggil Observasi');
    $s3_active = in_array($st, ['Layak Observasi', 'Dipanggil Observasi']) || ($obsDate && !$s3_done);

    // Stage 4: Keputusan Akhir
    $s4_done = in_array($st, ['Diterima', 'Ditolak']);
    $s4_active = ($s3_done || in_array($st, ['Lulus Observasi', 'Tidak Lulus Observasi'])) && !$s4_done;

    // Tentukan tab langkah aktif otomatis untuk Admin Grade
    $activeStep = 1;
    if ($s2_done && !$obsDate && !$s4_done) {
        $activeStep = 2; // Lolos berkas -> atur jadwal & kirim WA
    } elseif ($obsDate || $s3_done || $s4_done || $st === 'Dipanggil Observasi') {
        $activeStep = 3; // Sudah dijadwalkan / observasi selesai -> input hasil & keputusan
    }

    // Panduan ringkas untuk Admin Grade
    $guideText = match (true) {
        $st === 'Diterima' => 'Proses seleksi selesai. Ananda resmi DITERIMA dan datanya sudah terintegrasi ke Portal Siswa (PORSIS).',
        $st === 'Ditolak' || $adminSt === 'Tidak Lolos Administrasi' => 'Proses seleksi selesai dengan status belum diterima / tidak lolos administrasi.',
        $activeStep === 1 => 'Langkah saat ini: Periksa data & berkas calon murid, lalu simpan validasi pada Tab "1. Validasi Berkas".',
        $activeStep === 2 => 'Langkah saat ini: Tetapkan tanggal & lokasi observasi, sesuaikan pesan WA, lalu simpan pada Tab "2. Jadwal & WA".',
        default => 'Langkah saat ini: Setelah observasi dilakukan, input hasil penilaian & keputusan penerimaan pada Tab "3. Hasil & Keputusan".',
    };
@endphp

<div class="d-flex flex-column gap-3 pb-4">
    <!-- Top Navigation & Action Bar -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <a href="{{ route('admin.registrations.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 bg-white shadow-2xs">
            <i class="bi bi-arrow-left me-1"></i> Data Pendaftaran
        </a>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a class="btn btn-sm btn-outline-success rounded-pill px-3 bg-white shadow-2xs" href="{{ route('admin.registrations.pdf', $reg->id) }}" target="_blank">
                <i class="bi bi-file-pdf me-1"></i> Bukti PDF
            </a>
            @if($reg->observation_date)
                <a class="btn btn-sm btn-outline-primary rounded-pill px-3 bg-white shadow-2xs" href="{{ route('admin.registrations.observation-letter', $reg->id) }}" target="_blank">
                    <i class="bi bi-envelope-paper me-1"></i> Surat Observasi
                </a>
            @endif
            @if($reg->observation_result_file)
                <a class="btn btn-sm btn-info rounded-pill px-3 shadow-2xs text-white" href="{{ route('admin.registrations.observation-result-letter', $reg->id) }}" target="_blank" data-testid="btn-admin-sk-hasil">
                    <i class="bi bi-file-earmark-check me-1"></i> SK Hasil (Scan)
                </a>
            @elseif(!empty($reg->observation_result) || in_array($reg->status, ['Lulus Observasi', 'Tidak Lulus Observasi', 'Diterima', 'Ditolak'], true))
                <a class="btn btn-sm btn-outline-info rounded-pill px-3 bg-white shadow-2xs" href="{{ route('admin.registrations.observation-result-letter', $reg->id) }}" target="_blank" data-testid="btn-admin-sk-hasil">
                    <i class="bi bi-award me-1"></i> SK Hasil (Draft PDF)
                </a>
            @endif
            @if($reg->status === 'Diterima')
                @php $porsisStudent = \App\Models\Student::where('student_registration_id', $reg->id)->first(); @endphp
                @if($porsisStudent)
                    <a class="btn btn-sm btn-azhar rounded-pill px-3 shadow-2xs text-white" href="{{ route('admin.students.show', $porsisStudent->id) }}">
                        <i class="bi bi-mortarboard-fill me-1"></i> Biodata PORSIS
                    </a>
                @endif
            @endif
            @php
                $cleanPhone = preg_replace('/[^0-9+]/', '', (string)$reg->phone);
                $waPhone = preg_replace('/^0/', '62', $cleanPhone);
            @endphp
            @if($waPhone)
                <a href="https://wa.me/{{ $waPhone }}?text=Halo%20Bapak/Ibu%20Wali%20Murid%20{{ urlencode($reg->full_name) }},%20kami%20dari%20Panitia%20PPDB%20Al-Azhar%20Cairo%20Palembang" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 shadow-2xs text-white">
                    <i class="bi bi-whatsapp me-1"></i> Chat WhatsApp
                </a>
            @endif
        </div>
    </div>

    <!-- Header Card: Profil Utama & Alur Progres Terpadu -->
    <div class="card border-0 rounded-4 shadow-sm bg-white p-3 p-md-4" style="border: 1px solid #ECE7F5 !important;">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 pb-3 mb-3 border-bottom">
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                    <span class="badge rounded-pill px-3 py-1 fw-bold" style="background: linear-gradient(135deg, #6B2D8C 0%, #9333EA 100%); color: #fff; font-size: 0.82rem; letter-spacing: 0.03em;">
                        {{ $reg->registration_number }}
                    </span>
                    <x-grade-badge :grade="$reg->grade" />
                    <span class="badge bg-light text-dark border px-2 py-1">TA {{ $reg->academicYear->name }}</span>
                    <span class="badge bg-light text-dark border px-2 py-1">{{ $reg->campus->name }}</span>
                    <span class="status-pill status-{{ \Illuminate\Support\Str::slug($reg->status) }} py-1 px-3" data-testid="detail-status">
                        {{ $reg->status }}
                    </span>
                    @if($reg->is_alumni)
                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1">
                            <i class="bi bi-mortarboard-fill me-1"></i>Jalur Alumni ({{ $reg->source_nis }})
                        </span>
                    @endif
                    @if($reg->age_validation_status === 'Belum Cukup Umur')
                        <span class="badge bg-warning text-dark border border-warning-subtle px-2 py-1">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>Belum Cukup Umur
                        </span>
                    @endif
                </div>
                <h1 class="h3 fw-bold mb-1 text-dark" style="font-family: 'Arsenica Antiqua', Georgia, serif;">
                    {{ $reg->full_name }}
                </h1>
                <div class="text-muted small d-flex flex-wrap align-items-center gap-2">
                    <span>Panggilan: <strong class="text-dark">{{ $reg->nickname ?: '-' }}</strong></span>
                    <span>•</span>
                    <span>Terdaftar: {{ $reg->created_at?->translatedFormat('d F Y, H:i') }} WIB</span>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <button class="btn btn-sm btn-light border rounded-pill px-3 py-1.5 shadow-2xs text-secondary fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#historyLogCollapse" aria-expanded="false" aria-controls="historyLogCollapse">
                    <i class="bi bi-clock-history me-1 text-purple"></i> Log Riwayat ({{ $reg->histories->count() }})
                </button>
            </div>
        </div>

        <!-- Stepper 4 Tahap Bersih & Modern -->
        <div class="row g-2 mb-3">
            <div class="col-6 col-md-3">
                <div class="reg-step-box is-done">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="fw-bold small text-dark">1. Daftar Online</span>
                        <i class="bi bi-check-circle-fill text-success"></i>
                    </div>
                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem;">Selesai</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="reg-step-box {{ $s2_done ? 'is-done' : ($s2_active ? 'is-active' : '') }}">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="fw-bold small text-dark">2. Administrasi</span>
                        <i class="bi {{ $s2_done ? 'bi-check-circle-fill text-success' : ($s2_active ? 'bi-hourglass-split text-primary' : 'bi-circle text-muted') }}"></i>
                    </div>
                    @if($adminSt === 'Lolos Administrasi' || $s2_done)
                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem;">Lolos Berkas</span>
                    @elseif($adminSt === 'Tidak Lolos Administrasi')
                        <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 0.7rem;">Tidak Lolos</span>
                    @else
                        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle" style="font-size: 0.7rem;">Menunggu Validasi</span>
                    @endif
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="reg-step-box {{ $s3_done ? 'is-done' : ($s3_active ? 'is-active' : '') }}">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="fw-bold small text-dark">3. Observasi</span>
                        <i class="bi {{ $s3_done ? 'bi-check-circle-fill text-success' : ($obsDate ? 'bi-calendar-check-fill text-primary' : 'bi-circle text-muted') }}"></i>
                    </div>
                    @if($s3_done)
                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem;">
                            {{ $obsResult === 'Tidak Lulus' ? 'Tidak Lulus' : 'Observasi Selesai' }}
                        </span>
                    @elseif($obsDate)
                        <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.7rem;">
                            Jadwal: {{ $obsDate->format('d/m/Y') }}
                        </span>
                    @else
                        <span class="badge rounded-pill bg-light text-muted border" style="font-size: 0.7rem;">Belum Dijadwalkan</span>
                    @endif
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="reg-step-box {{ $st === 'Diterima' ? 'is-done' : ($st === 'Ditolak' ? 'is-rejected' : ($s4_active ? 'is-active' : '')) }}">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="fw-bold small text-dark">4. Keputusan</span>
                        <i class="bi {{ $st === 'Diterima' ? 'bi-patch-check-fill text-success' : ($st === 'Ditolak' ? 'bi-x-circle-fill text-danger' : 'bi-award text-muted') }}"></i>
                    </div>
                    @if($st === 'Diterima')
                        <span class="badge rounded-pill bg-success text-white" style="font-size: 0.7rem;">Diterima</span>
                    @elseif($st === 'Ditolak')
                        <span class="badge rounded-pill bg-danger text-white" style="font-size: 0.7rem;">Tidak Diterima</span>
                    @else
                        <span class="badge rounded-pill bg-light text-muted border" style="font-size: 0.7rem;">Belum Diputuskan</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Banner Panduan Langkah Saat Ini -->
        <div class="p-2 px-3 rounded-3 d-flex align-items-center gap-2 small" style="background: {{ $st === 'Diterima' ? '#ECFDF5' : '#FAF5FF' }}; border: 1px solid {{ $st === 'Diterima' ? '#A7F3D0' : '#E9D8FD' }}; color: {{ $st === 'Diterima' ? '#065F46' : '#4C1D95' }};">
            <i class="bi {{ $st === 'Diterima' ? 'bi-check-circle-fill text-success' : 'bi-lightbulb-fill text-purple' }} flex-shrink-0"></i>
            <span class="fw-medium">{{ $guideText }}</span>
        </div>

        <!-- Collapsible Log Riwayat Perubahan Status -->
        <div class="collapse" id="historyLogCollapse">
            <div class="p-3 rounded-3 border mt-3" style="background: #FAF9FD; border-color: #EDE8F7 !important;">
                <div class="d-flex flex-wrap align-items-stretch gap-2">
                    @forelse($reg->histories->sortBy('id') as $h)
                        <div class="card border rounded-3 p-2 bg-white shadow-2xs flex-grow-1 flex-md-grow-0" style="min-width: 220px; max-width: 300px; border-left: 4px solid {{ $loop->last ? '#6B2D8C' : '#94A3B8' }} !important;">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="status-pill status-{{ \Illuminate\Support\Str::slug($h->new_status) }} py-0 px-2 fw-semibold" style="font-size: 0.7rem;">
                                    {{ $h->new_status }}
                                </span>
                                <small class="text-muted" style="font-size: 0.68rem;">{{ $h->created_at?->translatedFormat('d M Y H:i') }}</small>
                            </div>
                            <div class="text-dark small" style="font-size: 0.74rem;">
                                <i class="bi bi-person-check text-purple me-1"></i>Oleh: <strong>{{ $h->changer->name ?? 'Sistem PPDB' }}</strong>
                            </div>
                            @if($h->note)
                                <div class="mt-1 p-1 rounded bg-light border text-secondary" style="font-size: 0.72rem;">{{ $h->note }}</div>
                            @endif
                        </div>
                    @empty
                        <div class="text-muted small">Belum ada riwayat perubahan status.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MAIN CONTENT GRID: KIRI = PROFIL (TAB), KANAN = AKSI (TAB)     -->
    <!-- ============================================================== -->
    <div class="row g-3 g-xl-4 align-items-stretch">

        <!-- KOLOM KIRI: PROFIL MURID & ORANG TUA -->
        <div class="col-lg-5">
            <div class="card border-0 rounded-4 shadow-sm bg-white h-100 overflow-hidden" style="border: 1px solid #ECE7F5 !important;">
                <div class="p-2 bg-light border-bottom">
                    <ul class="nav nav-pills nav-fill gap-1 reg-pill-tabs" id="studentInfoTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active rounded-pill py-2 px-2 small fw-semibold" data-bs-toggle="pill" data-bs-target="#info-murid" type="button" role="tab">
                                <i class="bi bi-person-fill me-1"></i>Data Murid
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-pill py-2 px-2 small fw-semibold" data-bs-toggle="pill" data-bs-target="#info-ortu" type="button" role="tab">
                                <i class="bi bi-people-fill me-1"></i>Orang Tua
                            </button>
                        </li>
                        @if($reg->notes->count())
                            <li class="nav-item" role="presentation">
                                <button class="nav-link rounded-pill py-2 px-2 small fw-semibold" data-bs-toggle="pill" data-bs-target="#info-catatan" type="button" role="tab">
                                    <i class="bi bi-journal-text me-1"></i>Catatan ({{ $reg->notes->count() }})
                                </button>
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="tab-content p-3 p-md-4">
                    <!-- Tab 1: Data Calon Murid -->
                    <div class="tab-pane fade show active" id="info-murid" role="tabpanel">
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="reg-data-tile">
                                    <span class="tile-label">Jenis Kelamin</span>
                                    <span class="tile-value">{{ $reg->gender === 'L' ? 'Laki-Laki' : 'Perempuan' }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="reg-data-tile">
                                    <span class="tile-label">NISN</span>
                                    <span class="tile-value font-monospace">{{ $reg->nisn ?: '-' }}</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="reg-data-tile">
                                    <span class="tile-label">Tempat, Tanggal Lahir</span>
                                    <span class="tile-value">{{ $reg->birth_place ?: '-' }}, {{ $reg->birth_date?->translatedFormat('d F Y') }}</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-3 rounded-3 border d-flex align-items-center justify-content-between flex-wrap gap-2" style="background: #FAF5FF; border-color: #E9D8FD !important;">
                                    <div>
                                        <span class="text-muted d-block" style="font-size: 0.68rem; text-transform: uppercase; font-weight: 700;">
                                            Usia per {{ \Carbon\Carbon::parse($reg->age_reference_date)->translatedFormat('d F Y') }}
                                        </span>
                                        <strong class="text-dark">{{ $reg->age_years }}th {{ $reg->age_months }}bl {{ $reg->age_days }}hr</strong>
                                    </div>
                                    @if($reg->age_validation_status === 'Belum Cukup Umur')
                                        <span class="badge bg-warning text-dark">Belum Cukup Umur</span>
                                    @else
                                        <span class="badge bg-success text-white"><i class="bi bi-check-circle me-1"></i>Memenuhi Syarat</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="reg-data-tile">
                                    <span class="tile-label">Status Keluarga</span>
                                    <span class="tile-value">{{ $reg->family_status ?: '-' }} (Anak ke-{{ $reg->child_order ?: '1' }})</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="reg-data-tile">
                                    <span class="tile-label">Asal Sekolah</span>
                                    <span class="tile-value">{{ $reg->previous_school ?: '-' }}</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="reg-data-tile">
                                    <span class="tile-label">Alamat Tempat Tinggal</span>
                                    <span class="tile-value fw-medium">{{ $reg->address ?: '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 2: Data Orang Tua -->
                    <div class="tab-pane fade" id="info-ortu" role="tabpanel">
                        <div class="d-flex flex-column gap-3">
                            <div class="reg-data-tile">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="badge bg-primary-subtle text-primary fw-bold" style="font-size: 0.72rem;">Data Ayah</span>
                                    @if($reg->father_phone)
                                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $reg->father_phone)) }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-2 py-0" style="font-size: 0.72rem;">
                                            <i class="bi bi-whatsapp me-1"></i>WA
                                        </a>
                                    @endif
                                </div>
                                <div class="fw-bold text-dark mb-1">{{ $reg->father_name ?: '-' }}</div>
                                <div class="small text-muted">Pekerjaan: <strong class="text-dark">{{ $reg->father_job ?: '-' }}</strong> • HP: <strong class="text-dark">{{ $reg->father_phone ?: '-' }}</strong></div>
                            </div>

                            <div class="reg-data-tile">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="badge bg-danger-subtle text-danger fw-bold" style="font-size: 0.72rem;">Data Ibu</span>
                                    @if($reg->mother_phone)
                                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $reg->mother_phone)) }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-2 py-0" style="font-size: 0.72rem;">
                                            <i class="bi bi-whatsapp me-1"></i>WA
                                        </a>
                                    @endif
                                </div>
                                <div class="fw-bold text-dark mb-1">{{ $reg->mother_name ?: '-' }}</div>
                                <div class="small text-muted">Pekerjaan: <strong class="text-dark">{{ $reg->mother_job ?: '-' }}</strong> • HP: <strong class="text-dark">{{ $reg->mother_phone ?: '-' }}</strong></div>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="reg-data-tile">
                                        <span class="tile-label">Kakek dari Ayah</span>
                                        <span class="tile-value">{{ $reg->grandfather_name ?: '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="reg-data-tile">
                                        <span class="tile-label">Kontak Utama</span>
                                        <span class="tile-value">{{ $reg->phone ?: '-' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 3: Catatan Admin -->
                    @if($reg->notes->count())
                        <div class="tab-pane fade" id="info-catatan" role="tabpanel">
                            <div class="d-flex flex-column gap-2" style="max-height: 360px; overflow-y: auto;">
                                @foreach($reg->notes as $n)
                                    <div class="reg-data-tile">
                                        <div class="d-flex justify-content-between align-items-center text-muted mb-1" style="font-size: 0.72rem;">
                                            <span class="badge bg-secondary-subtle text-secondary">{{ $n->note_type }}</span>
                                            <span>{{ $n->created_at?->format('d M Y H:i') }} • {{ $n->admin->name ?? '-' }}</span>
                                        </div>
                                        <div class="text-dark small">{{ $n->note }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: PANEL AKSI ADMIN GRADE (TAB 3 LANGKAH BERSIH & SEJAJAR) -->
        <div class="col-lg-7">
            <div class="card border-0 rounded-4 shadow-sm bg-white h-100 overflow-hidden" style="border: 1px solid #ECE7F5 !important;">
                <!-- Nav Tabs 3 Langkah Proses -->
                <div class="p-2 bg-light border-bottom">
                    <ul class="nav nav-pills nav-fill gap-1 reg-pill-tabs" id="adminProcessTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeStep === 1 ? 'active' : '' }} rounded-pill py-2 px-2 small fw-semibold d-flex align-items-center justify-content-center gap-1" id="tab-step-1" data-bs-toggle="pill" data-bs-target="#pane-step-1" type="button" role="tab">
                                @if($s2_done)<i class="bi bi-check-circle-fill text-success step-check-icon"></i>@endif
                                <span>1. Validasi Berkas</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeStep === 2 ? 'active' : '' }} rounded-pill py-2 px-2 small fw-semibold d-flex align-items-center justify-content-center gap-1" id="tab-step-2" data-bs-toggle="pill" data-bs-target="#pane-step-2" type="button" role="tab">
                                @if($obsDate)<i class="bi bi-check-circle-fill text-success step-check-icon"></i>@endif
                                <span>2. Jadwal &amp; WA</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeStep === 3 ? 'active' : '' }} rounded-pill py-2 px-2 small fw-semibold d-flex align-items-center justify-content-center gap-1" id="tab-step-3" data-bs-toggle="pill" data-bs-target="#pane-step-3" type="button" role="tab">
                                @if($s4_done)<i class="bi bi-check-circle-fill text-success step-check-icon"></i>@endif
                                <span>3. Hasil &amp; Keputusan</span>
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="tab-content p-3 p-md-4">
                    <!-- TAB 1: VALIDASI ADMINISTRASI -->
                    <div class="tab-pane fade {{ $activeStep === 1 ? 'show active' : '' }}" id="pane-step-1" role="tabpanel">
                        <div class="mb-3 pb-2 border-bottom">
                            <h6 class="fw-bold text-dark mb-0">Langkah 1: Validasi Berkas Administrasi</h6>
                            <small class="text-muted">Periksa kelengkapan data & tentukan kelayakan observasi</small>
                        </div>

                        <form method="POST" action="{{ route('admin.registrations.validate', $reg) }}">
                            @csrf
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1">Status Administrasi</label>
                                    <select name="administrative_status" class="form-select py-2" data-testid="input-admin-status">
                                        @foreach(['Menunggu Validasi','Lolos Administrasi','Tidak Lolos Administrasi'] as $s)
                                            <option @selected($reg->administrative_status === $s)>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1">Kelayakan Observasi</label>
                                    <select name="observation_eligibility" class="form-select py-2" data-testid="input-eligibility">
                                        @foreach(['Belum Ditentukan','Layak Observasi','Tidak Layak Observasi'] as $s)
                                            <option @selected($reg->observation_eligibility === $s)>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-dark mb-1">Catatan Validasi (Opsional)</label>
                                    <textarea name="note" class="form-control" rows="3" placeholder="Tuliskan catatan kelengkapan berkas bila diperlukan..."></textarea>
                                </div>
                            </div>
                            <div class="text-end pt-2 border-top">
                                <button class="btn btn-azhar rounded-pill px-4 py-2 fw-semibold" data-testid="btn-save-validation">
                                    <i class="bi bi-check2-circle me-1"></i> Simpan Validasi
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- TAB 2: JADWAL OBSERVASI & EDIT PESAN WA -->
                    <div class="tab-pane fade {{ $activeStep === 2 ? 'show active' : '' }}" id="pane-step-2" role="tabpanel">
                        <div class="mb-3 pb-2 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div>
                                <h6 class="fw-bold text-dark mb-0">Langkah 2: Jadwal Observasi &amp; Pesan WhatsApp</h6>
                                <small class="text-muted">Atur jadwal tatap muka &amp; sesuaikan isi pesan WA untuk orang tua</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalEditWaTemplate">
                                <i class="bi bi-pencil-square me-1"></i>Edit Template Default
                            </button>
                        </div>

                        <form method="POST" action="{{ route('admin.registrations.observation', $reg) }}" id="observationForm">
                            @csrf
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-dark mb-1">Tanggal Observasi</label>
                                    <input type="date" name="observation_date" id="obsDateInput" class="form-control py-2" value="{{ $reg->observation_date?->format('Y-m-d') }}" required data-testid="input-obs-date">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold text-dark mb-1">Jam</label>
                                    <input type="time" name="observation_time" id="obsTimeInput" class="form-control py-2" value="{{ $reg->observation_time }}" required data-testid="input-obs-time">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small fw-bold text-dark mb-1">Lokasi Kampus</label>
                                    <input name="observation_location" id="obsLocationInput" class="form-control py-2" value="{{ $reg->observation_location ?: 'Al-Azhar Cairo Palembang' }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1">Ruang</label>
                                    <input name="observation_room" id="obsRoomInput" class="form-control py-2" value="{{ $reg->observation_room }}" placeholder="Contoh: Ruang Observasi TK">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1">Catatan untuk OTM</label>
                                    <input name="observation_notes" id="obsNotesInput" class="form-control py-2" value="{{ $reg->observation_notes }}" placeholder="Contoh: Bawa alat mewarnai">
                                </div>
                            </div>

                            <!-- Kotak Edit Isi Pesan WhatsApp -->
                            <div class="p-3 rounded-3 border mb-3" style="background: #F0FDF4; border-color: #BBF7D0 !important;">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                    <label class="form-label small fw-bold text-success-emphasis mb-0 d-flex align-items-center gap-1">
                                        <i class="bi bi-whatsapp text-success fs-6"></i>
                                        <span>Isi Pesan WhatsApp yang Akan Dikirim</span>
                                    </label>
                                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-2 py-0 text-secondary fw-semibold" id="btnResetWaPreview" style="font-size: 0.74rem;" title="Kembalikan teks sesuai template default">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Template
                                    </button>
                                </div>
                                <textarea name="wa_message" id="waMessageInput" rows="6" class="form-control form-control-sm font-monospace bg-white" style="font-size: 0.78rem; line-height: 1.5;" data-testid="input-wa-message">{{ $composedWaMessage }}</textarea>
                                <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                                    Bisa diedit langsung untuk murid ini, atau klik <strong>Edit Template Default</strong> di atas untuk mengubah format standar semua murid.
                                </small>
                            </div>

                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-3 border-top">
                                <small class="text-muted">
                                    <i class="bi bi-whatsapp text-success me-1"></i>Notifikasi WA disiapkan otomatis
                                </small>
                                <div class="d-flex gap-2">
                                    @if($reg->observation_date)
                                        <button type="submit" form="resendWaForm" class="btn btn-outline-success rounded-pill px-3 py-2 fw-semibold" data-testid="btn-resend-wa">
                                            <i class="bi bi-arrow-repeat me-1"></i> Kirim Ulang WA
                                        </button>
                                    @endif
                                    <button type="submit" class="btn btn-azhar rounded-pill px-4 py-2 fw-semibold" data-testid="btn-save-observation">
                                        <i class="bi bi-calendar-check me-1"></i> Simpan &amp; Kirim WA
                                    </button>
                                </div>
                            </div>
                        </form>

                        @if($reg->observation_date)
                            <form method="POST" action="{{ route('admin.registrations.resend-wa', $reg) }}" id="resendWaForm" class="d-none">
                                @csrf
                                <input type="hidden" name="wa_message" id="resendWaMessageHidden">
                            </form>
                        @endif

                        @php $wa = session('wa'); @endphp
                        @if($wa)
                            <div class="alert alert-{{ $wa['sent'] ? 'success' : ($wa['wa_link'] ? 'info' : 'warning') }} mt-3 mb-0 p-3 rounded-3" data-testid="wa-alert">
                                @if($wa['sent'])
                                    <i class="bi bi-check-circle-fill me-1 text-success"></i> Pesan WhatsApp <b>terkirim otomatis</b> ke {{ $wa['phone'] }} (via Fonnte).
                                @elseif($wa['wa_link'])
                                    <div class="small mb-2">
                                        <i class="bi bi-whatsapp me-1 text-success"></i> Pesan siap dikirim ke <b>{{ $wa['phone'] }}</b>. Klik tombol di bawah untuk membuka WhatsApp:
                                    </div>
                                    <a href="{{ $wa['wa_link'] }}" target="_blank" class="btn btn-success btn-sm rounded-pill px-3" data-testid="btn-wa-open">
                                        <i class="bi bi-whatsapp me-1"></i> Buka WhatsApp &amp; Kirim
                                    </a>
                                @else
                                    <i class="bi bi-exclamation-triangle-fill me-1 text-warning"></i> {{ $wa['error'] ?? 'Tidak dapat mengirim WA.' }}
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- TAB 3: HASIL OBSERVASI & KEPUTUSAN AKHIR -->
                    <div class="tab-pane fade {{ $activeStep === 3 ? 'show active' : '' }}" id="pane-step-3" role="tabpanel">
                        <div class="mb-3 pb-2 border-bottom">
                            <h6 class="fw-bold text-dark mb-0">Langkah 3: Hasil Observasi &amp; Keputusan Akhir</h6>
                            <small class="text-muted">Catat hasil penilaian observasi dan tetapkan penerimaan murid baru</small>
                        </div>

                        <form method="POST" action="{{ route('admin.registrations.observation-result', $reg) }}">
                            @csrf
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1">Hasil Observasi</label>
                                    <select name="observation_result" class="form-select py-2" data-testid="input-obs-result">
                                        <option value="Lulus" @selected($reg->observation_result === 'Lulus')>Lulus Observasi</option>
                                        <option value="Tidak Lulus" @selected($reg->observation_result === 'Tidak Lulus')>Tidak Lulus Observasi</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1">Keputusan Penerimaan</label>
                                    <select name="decision" class="form-select py-2" data-testid="input-decision">
                                        <option value="Belum" @selected(empty($reg->status) || $reg->status === 'Terdaftar' || $reg->status === 'Menunggu Validasi')>Belum Diputuskan</option>
                                        <option value="Diterima" @selected($reg->status === 'Diterima')>Diterima Menjadi Murid Baru</option>
                                        <option value="Ditolak" @selected($reg->status === 'Ditolak')>Ditolak / Belum Memenuhi Syarat</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-dark mb-1">Catatan Keputusan / Penilaian Observasi</label>
                                    <textarea name="note" class="form-control" rows="3" placeholder="Catatan hasil penilaian pemetaan ananda..."></textarea>
                                </div>
                            </div>
                            <div class="text-end pt-2 border-top">
                                <button class="btn btn-azhar rounded-pill px-4 py-2 fw-semibold" data-testid="btn-save-result">
                                    <i class="bi bi-save me-1"></i> Simpan Hasil &amp; Keputusan
                                </button>
                            </div>
                        </form>

                        <hr class="my-4">
                        <div>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                <div>
                                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-file-earmark-arrow-up text-primary me-1"></i> Upload Scan / PDF SK Hasil Observasi</h6>
                                    <small class="text-muted">Unggah file SK resmi hasil scan (PDF/JPG/PNG, maks. 5 MB) agar dapat diunduh oleh Orang Tua.</small>
                                </div>
                                @if($reg->observation_result_file)
                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                        <i class="bi bi-check-circle-fill me-1"></i> File SK Tersedia
                                    </span>
                                @endif
                            </div>

                            @if($reg->observation_result_file)
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-2 px-3 rounded-3 mb-2" style="background:#F0FDF4; border:1px solid #BBF7D0;">
                                    <div class="small text-dark">
                                        <i class="bi bi-file-earmark-check-fill text-success me-1"></i>
                                        Diunggah {{ $reg->observation_result_uploaded_at?->format('d M Y H:i') }}
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.registrations.observation-result-letter', $reg->id) }}" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 py-0" style="font-size:0.75rem;">
                                            <i class="bi bi-download me-1"></i> Unduh SK
                                        </a>
                                        <form method="POST" action="{{ route('admin.registrations.observation-result-file.destroy', $reg) }}" class="m-0" onsubmit="return confirm('Hapus file SK hasil observasi ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0" style="font-size:0.75rem;" data-testid="btn-delete-sk-file">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('admin.registrations.observation-result-file.upload', $reg) }}" enctype="multipart/form-data" class="d-flex flex-wrap align-items-center gap-2">
                                @csrf
                                <input type="file" name="sk_file" accept=".pdf,.jpg,.jpeg,.png,.webp" class="form-control form-control-sm flex-grow-1" style="max-width:340px;" required data-testid="input-sk-file">
                                <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold" data-testid="btn-upload-sk-file">
                                    <i class="bi bi-upload me-1"></i> {{ $reg->observation_result_file ? 'Ganti File SK' : 'Unggah File SK' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BARIS PEMBAYARAN 2 TAHAP (KANAN - KIRI) -->
    <div class="row g-3 mt-1">
        <!-- KIRI: TAHAP 1 PEMBAYARAN CASH (RP 300.000) -->
        <div class="col-lg-6">
            <div class="card border-0 rounded-4 shadow-sm bg-white h-100 overflow-hidden" style="border: 1px solid #ECE7F5 !important;">
                <div class="p-3 p-md-4 d-flex flex-column h-100">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                        <div>
                            <h6 class="fw-bold text-dark mb-0">
                                <i class="bi bi-cash-coin text-success me-1"></i> Tahap 1: Uang Pendaftaran (Cash)
                            </h6>
                            <small class="text-muted">Pembayaran langsung ke panitia/kasir sekolah</small>
                        </div>
                        @if($reg->payment_status === 'Lunas')
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-semibold" data-testid="payment-status-badge">
                                <i class="bi bi-check-circle-fill me-1"></i> Lunas (Cash Rp {{ number_format($reg->payment_amount ?: 300000, 0, ',', '.') }})
                            </span>
                        @else
                            <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2 fw-semibold" data-testid="payment-status-badge">
                                <i class="bi bi-hourglass-split me-1"></i> Belum Bayar
                            </span>
                        @endif
                    </div>

                    @if($reg->payment_status === 'Lunas')
                        <div class="row g-2 mb-3">
                            <div class="col-sm-4">
                                <div class="reg-data-tile">
                                    <span class="tile-label">Nominal</span>
                                    <span class="tile-value text-success">Rp {{ number_format($reg->payment_amount ?: 300000, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="reg-data-tile">
                                    <span class="tile-label">Tanggal Bayar</span>
                                    <span class="tile-value">{{ $reg->paid_at ? $reg->paid_at->format('d M Y H:i') : '-' }}</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="reg-data-tile">
                                    <span class="tile-label">Diterima Oleh</span>
                                    <span class="tile-value">{{ $reg->paidByUser->name ?? '-' }}</span>
                                </div>
                            </div>
                            @if($reg->payment_note)
                                <div class="col-12">
                                    <div class="reg-data-tile">
                                        <span class="tile-label">Catatan Pembayaran</span>
                                        <span class="tile-value fw-normal">{{ $reg->payment_note }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('admin.registrations.payment', $reg) }}" class="text-end" onsubmit="return confirm('Batalkan status lunas untuk pendaftar ini?');">
                            @csrf
                            <input type="hidden" name="action" value="mark_unpaid">
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" data-testid="btn-mark-unpaid">
                                <i class="bi bi-x-circle me-1"></i> Batalkan Status Lunas
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.registrations.payment', $reg) }}" class="row g-2 align-items-end">
                            @csrf
                            <input type="hidden" name="action" value="mark_paid">
                            <div class="col-sm-4">
                                <label class="form-label small fw-bold text-dark mb-1">Nominal Cash (Rp)</label>
                                <input type="number" name="payment_amount" class="form-control form-control-sm py-2" value="{{ $reg->payment_amount ?: 300000 }}" min="0" required data-testid="input-payment-amount">
                            </div>
                            <div class="col-sm-8">
                                <label class="form-label small fw-bold text-dark mb-1">Catatan (Opsional)</label>
                                <input type="text" name="payment_note" class="form-control form-control-sm py-2" placeholder="Mis. Diterima tunai di loket panitia" value="{{ $reg->payment_note }}" data-testid="input-payment-note">
                            </div>
                            <div class="col-12 text-end pt-2">
                                <button type="submit" class="btn btn-success rounded-pill px-4 py-2 fw-semibold" data-testid="btn-mark-paid">
                                    <i class="bi bi-check2-circle me-1"></i> Sudah Bayar Cash (Rp 300.000)
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- KANAN: TAHAP 2 PEMBAYARAN DAFTAR ULANG (TRANSFER BANK) -->
        <div class="col-lg-6">
            <div class="card border-0 rounded-4 shadow-sm bg-white h-100 overflow-hidden" style="border: 1px solid #ECE7F5 !important;">
                <div class="p-3 p-md-4 d-flex flex-column h-100">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                        <div>
                            <h6 class="fw-bold text-dark mb-0">
                                <i class="bi bi-bank text-primary me-1"></i> Tahap 2: Pembayaran Daftar Ulang (Transfer Bank)
                            </h6>
                            <small class="text-muted">Dibayarkan setelah calon murid dinyatakan <strong>Diterima</strong></small>
                        </div>
                        @if($reg->rereg_payment_status === 'Lunas')
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-semibold" data-testid="rereg-status-badge">
                                <i class="bi bi-check-circle-fill me-1"></i> Lunas (Rp {{ number_format($reg->rereg_payment_amount ?? 0, 0, ',', '.') }})
                            </span>
                        @else
                            <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2 fw-semibold" data-testid="rereg-status-badge">
                                <i class="bi bi-clock me-1"></i> Belum Daftar Ulang
                            </span>
                        @endif
                    </div>

                    @if($reregConfig)
                        <div class="alert alert-light border rounded-3 py-2 px-3 small mb-3">
                            <div class="fw-semibold text-dark"><i class="bi bi-info-circle me-1 text-primary"></i>Acuan Rekening ({{ $reg->grade->code ?? 'Semua' }} • {{ $reg->campus->name ?? 'Semua' }}):</div>
                            <div class="text-muted">
                                <strong>{{ $reregConfig->bank_name }}</strong> · No. Rek: <strong class="font-monospace text-dark">{{ $reregConfig->account_number }}</strong> (a.n. {{ $reregConfig->account_holder }}) · Nominal: <strong class="text-dark">Rp {{ number_format($reregConfig->amount, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    @endif

                    @if($reg->rereg_payment_status === 'Lunas')
                        <div class="row g-2 mb-3">
                            <div class="col-sm-4">
                                <div class="reg-data-tile">
                                    <span class="tile-label">Nominal Transfer</span>
                                    <span class="tile-value text-success">Rp {{ number_format($reg->rereg_payment_amount ?? 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="reg-data-tile">
                                    <span class="tile-label">Rekening Tujuan</span>
                                    <span class="tile-value">{{ $reg->rereg_bank_name ?: '-' }} {{ $reg->rereg_account_number ? '('.$reg->rereg_account_number.')' : '' }}</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="reg-data-tile">
                                    <span class="tile-label">Tgl Verifikasi &amp; Admin</span>
                                    <span class="tile-value">{{ $reg->rereg_paid_at ? $reg->rereg_paid_at->format('d M Y H:i') : '-' }} • {{ $reg->reregPaidByUser->name ?? '-' }}</span>
                                </div>
                            </div>
                            @if($reg->rereg_payment_note)
                                <div class="col-12">
                                    <div class="reg-data-tile">
                                        <span class="tile-label">Catatan Daftar Ulang</span>
                                        <span class="tile-value fw-normal">{{ $reg->rereg_payment_note }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('admin.registrations.rereg-payment', $reg) }}" class="text-end" onsubmit="return confirm('Batalkan status lunas Daftar Ulang untuk pendaftar ini?');">
                            @csrf
                            <input type="hidden" name="action" value="mark_unpaid">
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" data-testid="btn-rereg-unpaid">
                                <i class="bi bi-x-circle me-1"></i> Batalkan Lunas Daftar Ulang
                            </button>
                        </form>
                    @else
                        @if($reg->status !== 'Diterima')
                            <div class="alert alert-warning py-2 px-3 small mb-3">
                                <i class="bi bi-exclamation-triangle me-1"></i> Status seleksi saat ini masih <strong>{{ $reg->status }}</strong>. Pencatatan Daftar Ulang umumnya dilakukan setelah status menjadi <strong>Diterima</strong>.
                            </div>
                        @endif
                        <form method="POST" action="{{ route('admin.registrations.rereg-payment', $reg) }}" class="row g-2 align-items-end">
                            @csrf
                            <input type="hidden" name="action" value="mark_paid">
                            <div class="col-sm-4">
                                <label class="form-label small fw-bold text-dark mb-1">Nominal Transfer (Rp)</label>
                                <input type="number" name="rereg_payment_amount" class="form-control form-control-sm py-2" value="{{ $reg->rereg_payment_amount ?? ($reregConfig->amount ?? '') }}" min="0" placeholder="Mis. 12500000" required data-testid="input-rereg-amount">
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label small fw-bold text-dark mb-1">Bank Tujuan</label>
                                <input type="text" name="rereg_bank_name" class="form-control form-control-sm py-2" value="{{ $reg->rereg_bank_name ?? ($reregConfig->bank_name ?? '') }}" placeholder="Mis. BSI / Mandiri" data-testid="input-rereg-bank">
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label small fw-bold text-dark mb-1">No. Rekening</label>
                                <input type="text" name="rereg_account_number" class="form-control form-control-sm py-2" value="{{ $reg->rereg_account_number ?? ($reregConfig->account_number ?? '') }}" placeholder="No. rekening tujuan" data-testid="input-rereg-account">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-dark mb-1">Catatan Transfer (Opsional)</label>
                                <input type="text" name="rereg_payment_note" class="form-control form-control-sm py-2" value="{{ $reg->rereg_payment_note }}" placeholder="Mis. Mutasi BSI tgl 07/12/2026 a.n. Ibu..." data-testid="input-rereg-note">
                            </div>
                            <div class="col-12 text-end pt-2">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold" data-testid="btn-rereg-paid">
                                    <i class="bi bi-check2-circle me-1"></i> Tandai Lunas Daftar Ulang (Transfer)
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Template Default Pesan WhatsApp -->
<div class="modal fade" id="modalEditWaTemplate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="{{ route('admin.registrations.wa-template') }}" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <div class="modal-header border-bottom p-3 px-4" style="background:#FAF7FC;">
                <h5 class="modal-title fw-bold text-dark mb-0">
                    <i class="bi bi-whatsapp text-success me-2"></i>Edit Template Pesan WhatsApp Default
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="small text-secondary mb-2">
                    Template ini digunakan secara otomatis setiap kali panitia menetapkan atau mengirim ulang jadwal observasi. Klik variabel di bawah untuk menyisipkan ke dalam pesan:
                </p>
                <div class="d-flex flex-wrap gap-1 mb-3" id="waPlaceholderChips">
                    @foreach(['{nama_anak}', '{no_pendaftaran}', '{jenjang}', '{tahun_ajaran}', '{kampus}', '{tanggal}', '{waktu}', '{lokasi}', '{ruang_baris}', '{catatan_baris}'] as $ph)
                        <button type="button" class="btn btn-sm btn-light border rounded-pill px-2 py-0 font-monospace wa-ph-chip" data-ph="{{ $ph }}" style="font-size: 0.72rem;">
                            {{ $ph }}
                        </button>
                    @endforeach
                </div>
                <textarea name="wa_observation_template" id="waDefaultTemplateTextarea" rows="10" class="form-control font-monospace small" required data-testid="input-wa-template">{{ $waTemplate }}</textarea>
            </div>
            <div class="modal-footer border-top p-3 px-4 bg-light">
                <button type="button" class="btn btn-light border rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-azhar rounded-pill px-4 text-white fw-semibold" data-testid="btn-save-wa-template">
                    <i class="bi bi-save me-1"></i> Simpan Template Default
                </button>
            </div>
        </form>
    </div>
</div>

@push('head')
<style>
    .text-purple { color: #6B2D8C !important; }
    .shadow-2xs { box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04); }

    /* Stepper Boxes */
    .reg-step-box {
        padding: 0.7rem 0.85rem;
        border-radius: 0.75rem;
        border: 1px solid #E2E8F0;
        background: #F8FAFC;
        height: 100%;
        text-align: left;
    }
    .reg-step-box.is-done {
        background: #F0FDF4;
        border-color: #BBF7D0;
    }
    .reg-step-box.is-active {
        background: #FAF5FF;
        border-color: #D8B4FE;
    }
    .reg-step-box.is-rejected {
        background: #FEF2F2;
        border-color: #FECACA;
    }

    /* Pill Tabs */
    .reg-pill-tabs .nav-link {
        color: #475569;
        transition: all 0.2s ease;
    }
    .reg-pill-tabs .nav-link:hover {
        color: #6B2D8C;
        background: #F3E8FF;
    }
    .reg-pill-tabs .nav-link.active {
        background: linear-gradient(135deg, #3A154F 0%, #6B2D8C 100%) !important;
        color: #FFFFFF !important;
        box-shadow: 0 3px 10px rgba(107, 45, 140, 0.2);
    }
    .reg-pill-tabs .nav-link.active .step-check-icon {
        color: #86EFAC !important;
    }

    /* Data Tiles */
    .reg-data-tile {
        background: #FAF8FC;
        border: 1px solid #F1EAFA;
        border-radius: 0.75rem;
        padding: 0.65rem 0.85rem;
    }
    .reg-data-tile .tile-label {
        display: block;
        font-size: 0.68rem;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 0.15rem;
    }
    .reg-data-tile .tile-value {
        display: block;
        font-size: 0.88rem;
        font-weight: 600;
        color: #1F1626;
        line-height: 1.35;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const waInput = document.getElementById('waMessageInput');
    const resendHidden = document.getElementById('resendWaMessageHidden');
    const resendForm = document.getElementById('resendWaForm');
    const resetBtn = document.getElementById('btnResetWaPreview');

    const dateInput = document.getElementById('obsDateInput');
    const timeInput = document.getElementById('obsTimeInput');
    const locInput = document.getElementById('obsLocationInput');
    const roomInput = document.getElementById('obsRoomInput');
    const notesInput = document.getElementById('obsNotesInput');

    const rawTemplate = @json($waTemplate);
    const studentMeta = {
        nama_anak: @json($reg->full_name),
        no_pendaftaran: @json($reg->registration_number),
        jenjang: @json($reg->grade?->code ?? '-'),
        tahun_ajaran: @json($reg->academicYear?->name ?? '-'),
        kampus: @json($reg->campus?->name ?? '-'),
    };

    let manuallyEdited = false;

    function formatIndoDate(dateStr) {
        if (!dateStr) return '-';
        try {
            const d = new Date(dateStr + 'T00:00:00');
            return d.toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
        } catch (e) {
            return dateStr;
        }
    }

    function renderWaFromTemplate() {
        if (!waInput) return;
        const tanggal = formatIndoDate(dateInput?.value);
        const waktu = timeInput?.value ? timeInput.value.substring(0, 5) + ' WIB' : '-';
        const lokasi = locInput?.value?.trim() || '-';
        const ruang = roomInput?.value?.trim() || '';
        const catatan = notesInput?.value?.trim() || '';

        let msg = rawTemplate
            .replaceAll('{nama_anak}', studentMeta.nama_anak)
            .replaceAll('{no_pendaftaran}', studentMeta.no_pendaftaran)
            .replaceAll('{jenjang}', studentMeta.jenjang)
            .replaceAll('{tahun_ajaran}', studentMeta.tahun_ajaran)
            .replaceAll('{kampus}', studentMeta.kampus)
            .replaceAll('{tanggal}', tanggal)
            .replaceAll('{waktu}', waktu)
            .replaceAll('{lokasi}', lokasi)
            .replaceAll('{ruang}', ruang || '-')
            .replaceAll('{ruang_baris}', ruang ? '\nRuang: ' + ruang : '')
            .replaceAll('{catatan}', catatan || '-')
            .replaceAll('{catatan_baris}', catatan ? '\nCatatan: ' + catatan : '');

        waInput.value = msg;
    }

    if (waInput) {
        waInput.addEventListener('input', function () {
            manuallyEdited = true;
        });
    }

    [dateInput, timeInput, locInput, roomInput, notesInput].forEach(el => {
        if (el) {
            el.addEventListener('input', function () {
                if (!manuallyEdited) renderWaFromTemplate();
            });
            el.addEventListener('change', function () {
                if (!manuallyEdited) renderWaFromTemplate();
            });
        }
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            manuallyEdited = false;
            renderWaFromTemplate();
        });
    }

    if (resendForm && resendHidden && waInput) {
        resendForm.addEventListener('submit', function () {
            resendHidden.value = waInput.value;
        });
    }

    // Jika ada session('wa'), otomatis buka tab Langkah 2 agar alert WA langsung terlihat
    @if(session('wa'))
        const step2Tab = document.getElementById('tab-step-2');
        if (step2Tab && typeof bootstrap !== 'undefined') {
            bootstrap.Tab.getOrCreateInstance(step2Tab).show();
        }
    @endif

    // Sisipkan placeholder saat klik chip di modal Edit Template Default
    const tplTextarea = document.getElementById('waDefaultTemplateTextarea');
    document.querySelectorAll('.wa-ph-chip').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!tplTextarea) return;
            const ph = this.getAttribute('data-ph');
            const start = tplTextarea.selectionStart;
            const end = tplTextarea.selectionEnd;
            const val = tplTextarea.value;
            tplTextarea.value = val.substring(0, start) + ph + val.substring(end);
            tplTextarea.focus();
            tplTextarea.setSelectionRange(start + ph.length, start + ph.length);
        });
    });
});
</script>
@endpush
@endsection
