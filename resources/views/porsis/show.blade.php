@extends('layouts.public')
@section('title', 'Biodata Portal Siswa (PORSIS) - ' . $student->full_name)

@section('content')
@php
    $formatIncome = function($val) {
        if (empty($val) || $val === '-' || $val === 'Rp. -' || $val === 'Rp -') return '-';
        $digits = preg_replace('/\D/', '', (string)$val);
        return $digits !== '' ? 'Rp ' . number_format((float)$digits, 0, ',', '.') : $val;
    };

    $calculateAge = function($birthDate) {
        if (!$birthDate) return null;
        try {
            $date = \Carbon\Carbon::parse($birthDate);
            $diff = $date->diff(\Carbon\Carbon::now());
            return "{$diff->y} Thn {$diff->m} Bln";
        } catch (\Throwable $e) {
            return null;
        }
    };

    $toWhatsapp = function($phone) {
        if (empty($phone)) return null;
        $clean = preg_replace('/[^0-9]/', '', (string)$phone);
        if (str_starts_with($clean, '0')) {
            $clean = '62' . substr($clean, 1);
        }
        return $clean;
    };

    $studentAge = $calculateAge($student->birth_date);
    $fatherAge = $calculateAge($student->father_birth_date);
    $motherAge = $calculateAge($student->mother_birth_date);
    $guardianAge = $calculateAge($student->guardian_birth_date);

    $studentWa = $toWhatsapp($student->phone);
    $fatherWa = $toWhatsapp($student->father_phone);
    $motherWa = $toWhatsapp($student->mother_phone);
    $guardianWa = $toWhatsapp($student->guardian_phone);
    $mainWa = $fatherWa ?: ($motherWa ?: $studentWa);
@endphp

<div class="container py-3 py-md-4" style="max-width: 1040px;">
    <!-- Navigasi & Action Bar -->
    <div class="d-flex align-items-center justify-content-between mb-3.5 flex-wrap gap-2">
        <a href="{{ route('registration.result', $registration->registration_number) }}" class="btn btn-sm btn-light border rounded-pill px-3 py-1.5 shadow-2xs text-secondary fw-semibold d-inline-flex align-items-center gap-1.5 hover-purple">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Bukti Pendaftaran</span>
        </a>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('porsis.form', $registration->registration_number) }}" class="btn btn-azhar btn-sm rounded-pill px-3.5 py-1.5 shadow-sm text-white fw-bold d-inline-flex align-items-center gap-1.5">
                <i class="bi bi-pencil-square"></i>
                <span>Perbarui Formulir</span>
            </a>
            <button onclick="window.print()" class="btn btn-light btn-sm rounded-pill px-3 py-1.5 border shadow-2xs d-inline-flex align-items-center gap-1.5 text-dark fw-semibold">
                <i class="bi bi-printer"></i>
                <span class="d-none d-sm-inline">Cetak Halaman</span>
            </button>
        </div>
    </div>

    <!-- Alert Sukses Simpan Data -->
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-4 shadow-sm p-3 mb-4 d-flex align-items-center gap-3" style="background: #F0FDF4; border: 1.5px solid #BBF7D0 !important;">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 36px; height: 36px; background: #10B981; font-size: 1.1rem;">
                <i class="bi bi-check-lg"></i>
            </div>
            <div>
                <strong class="d-block text-success" style="font-size: 0.95rem;">Alhamdulillah, Data PORSIS Berhasil Disimpan!</strong>
                <span class="small text-secondary">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- Modern Executive Profile Hero Card -->
    <div class="card border-0 rounded-4 shadow-sm bg-white p-3.5 p-md-4 mb-4 position-relative overflow-hidden porsis-hero-card" style="border: 1.5px solid #E9D8FD !important; box-shadow: 0 12px 32px rgba(107, 45, 140, 0.08) !important;">
        <div style="position: absolute; top: -40px; right: -40px; width: 140px; height: 140px; background: radial-gradient(circle, rgba(167, 139, 250, 0.2) 0%, transparent 70%); border-radius: 50%; pointer-events: none;"></div>
        
        <div class="row align-items-center g-3.5 position-relative">
            <!-- Foto Profil Siswa -->
            <div class="col-12 col-sm-auto text-center text-sm-start">
                <div class="rounded-4 border overflow-hidden bg-light shadow-2xs d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 125px; border-color: #E2E8F0 !important;">
                    @if($student->photo)
                        <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->full_name }}" class="w-100 h-100 object-fit-cover">
                    @else
                        <div class="text-center p-2 text-muted">
                            <i class="bi bi-person-fill text-secondary" style="font-size: 3rem; opacity: 0.35;"></i>
                            <div style="font-size: 0.65rem;" class="text-muted fw-semibold">Belum Ada Foto</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Identitas Pokok & Badge Terorganisir -->
            <div class="col-12 col-sm">
                <!-- Badges Row -->
                <div class="d-flex align-items-center gap-1.5 flex-wrap mb-2">
                    <!-- NIS / No Induk -->
                    <span class="badge rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="background: linear-gradient(135deg, #3A154F 0%, #6B2D8C 100%); color: #fff; font-size: 0.8rem; letter-spacing: 0.02em;">
                        <i class="bi bi-person-badge"></i>
                        <span>NIS: {{ $student->student_number ?: 'Menunggu Verifikasi' }}</span>
                        @if($student->student_number)
                            <button type="button" class="btn p-0 text-white opacity-75 hover-opacity-100 border-0 ms-1 copy-btn" data-clipboard-text="{{ $student->student_number }}" title="Salin NIS">
                                <i class="bi bi-copy" style="font-size: 0.75rem;"></i>
                            </button>
                        @endif
                    </span>

                    <span class="badge rounded-pill bg-light text-dark border px-2.5 py-1 fw-semibold" style="font-size: 0.75rem;">
                        {{ $student->grade?->code ?? 'Grade' }} - {{ $student->campus?->name ?? 'Kampus' }}
                    </span>

                    <span class="badge rounded-pill bg-light text-secondary border px-2.5 py-1 fw-semibold" style="font-size: 0.75rem;">
                        TA {{ $student->academicYear?->name ?? '-' }}
                    </span>

                    <span class="badge rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 0.75rem; background: {{ $student->gender === 'L' ? '#EFF6FF' : '#FDF2F8' }}; color: {{ $student->gender === 'L' ? '#1D4ED8' : '#BE185D' }}; border: 1px solid {{ $student->gender === 'L' ? '#BFDBFE' : '#FBCFE8' }};">
                        <i class="bi bi-gender-{{ $student->gender === 'L' ? 'male' : 'female' }} me-0.5"></i>
                        {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </span>
                </div>

                <!-- Nama Lengkap Murid -->
                <h1 class="h3 fw-bold text-dark mb-2" style="font-family: 'Arsenica Antiqua', Georgia, serif; letter-spacing: -0.01em;">
                    {{ $student->full_name }}
                </h1>

                <!-- Info Chips Sejajar -->
                <div class="d-flex flex-wrap align-items-center gap-1.5 gap-sm-2">
                    <span class="porsis-info-chip">
                        <i class="bi bi-tag text-purple me-1"></i>Panggilan: <strong>{{ $student->nickname ?: '-' }}</strong>
                    </span>
                    <span class="porsis-info-chip">
                        <i class="bi bi-calendar3 text-purple me-1"></i>Lahir: <strong>{{ $student->birth_place ?: '-' }}, {{ $student->birth_date?->translatedFormat('d F Y') ?: '-' }}</strong>
                        @if($studentAge)<span class="text-muted ms-1">({{ $studentAge }})</span>@endif
                    </span>
                    <span class="porsis-info-chip">
                        <i class="bi bi-moon-stars text-purple me-1"></i>Agama: <strong>{{ $student->religion ?: 'Islam' }}</strong>
                    </span>
                    <span class="porsis-info-chip">
                        <i class="bi bi-flag text-purple me-1"></i>Kewarganegaraan: <strong>{{ $student->citizenship ?: 'WNI' }}</strong>
                    </span>
                </div>
            </div>

            <!-- Widget Ringkas Kelengkapan Data -->
            <div class="col-12 col-md-auto">
                <div class="rounded-4 p-3 d-flex flex-column gap-2 text-center text-md-start" style="background: #FAF8FC; border: 1.5px solid #E9D8FD; min-width: 210px;">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <span class="text-muted small fw-bold">Kelengkapan Data</span>
                        <span class="badge rounded-pill px-2.5 py-1 fw-bold {{ $student->data_completion_status === 'Lengkap' ? 'bg-success text-white' : 'bg-warning text-dark' }}" style="font-size: 0.72rem;">
                            {{ $student->data_completion_status }}
                        </span>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <div class="progress flex-grow-1" style="height: 8px; border-radius: 999px; background: #E9D8FD;">
                            <div class="progress-bar rounded-pill" role="progressbar" style="width: {{ $student->completion_percentage }}%; background: linear-gradient(90deg, #6B2D8C, #10B981);" aria-valuenow="{{ $student->completion_percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <span class="fw-bold text-dark small">{{ $student->completion_percentage }}%</span>
                    </div>

                    <div class="text-muted" style="font-size: 0.74rem;">
                        @if($student->data_completion_status === 'Lengkap')
                            <i class="bi bi-check2-all text-success me-1"></i>Data buku induk telah lengkap
                        @else
                            <i class="bi bi-exclamation-circle text-warning me-1"></i>Lengkapi sisa kolom wajib
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Nav Tabs Modern (Pill Navigation) -->
    <div class="bg-white p-2 rounded-4 shadow-sm border mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2 porsis-nav-container" style="border-color: #ECE7F5 !important;">
        <ul class="nav nav-pills gap-1.5 mb-0" id="porsisPublicTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill px-3.5 py-2 fw-bold d-inline-flex align-items-center gap-2" id="tab-siswa-btn" data-bs-toggle="pill" data-bs-target="#tab-siswa" type="button" role="tab" aria-controls="tab-siswa" aria-selected="true" style="font-size: 0.84rem;">
                    <i class="bi bi-person-badge-fill"></i>
                    <span>1. Biodata Calon Murid</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-3.5 py-2 fw-bold d-inline-flex align-items-center gap-2" id="tab-ortu-btn" data-bs-toggle="pill" data-bs-target="#tab-ortu" type="button" role="tab" aria-controls="tab-ortu" aria-selected="false" style="font-size: 0.84rem;">
                    <i class="bi bi-people-fill"></i>
                    <span>2. Orang Tua & Wali Murid</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-3.5 py-2 fw-bold d-inline-flex align-items-center gap-2" id="tab-ppdb-btn" data-bs-toggle="pill" data-bs-target="#tab-ppdb" type="button" role="tab" aria-controls="tab-ppdb" aria-selected="false" style="font-size: 0.84rem;">
                    <i class="bi bi-file-earmark-check-fill"></i>
                    <span>3. Riwayat Seleksi & Dokumen</span>
                </button>
            </li>
        </ul>

        <div class="text-muted small px-2 d-none d-md-block">
            <i class="bi bi-shield-check text-success me-1"></i>Portal Siswa Al-Azhar Cairo
        </div>
    </div>

    <!-- Tab Content Panels -->
    <div class="tab-content" id="porsisPublicTabContent">
        <!-- ======================================================== -->
        <!-- TAB 1: BIODATA CALON MURID                               -->
        <!-- ======================================================== -->
        <div class="tab-pane fade show active" id="tab-siswa" role="tabpanel" aria-labelledby="tab-siswa-btn">
            <div class="porsis-cards-stack">
                <!-- Card 1: Dokumen Kependudukan & Nomor Registrasi -->
                <div class="card border-0 rounded-4 shadow-sm bg-white p-3.5 p-md-4" style="border: 1px solid #ECE7F5 !important;">
                    <div class="d-flex align-items-center gap-2 pb-2 mb-3 border-bottom">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; background: #6B2D8C; font-size: 0.95rem;">
                            <i class="bi bi-card-heading"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Dokumen Kependudukan & Nomor Registrasi</h6>
                            <small class="text-muted">Nomor identitas resmi kependudukan dan dinas pendidikan</small>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="porsis-data-tile">
                                <span class="tile-label">NIK Murid (16 Digit)</span>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <span class="tile-value font-monospace">{{ $student->nik ?: '-' }}</span>
                                    @if($student->nik)
                                        <button type="button" class="btn p-0 border-0 copy-btn text-muted hover-purple" data-clipboard-text="{{ $student->nik }}" title="Salin NIK">
                                            <i class="bi bi-copy"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Nomor Kartu Keluarga (KK)</span>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <span class="tile-value font-monospace">{{ $student->kk_number ?: '-' }}</span>
                                    @if($student->kk_number)
                                        <button type="button" class="btn p-0 border-0 copy-btn text-muted hover-purple" data-clipboard-text="{{ $student->kk_number }}" title="Salin No KK">
                                            <i class="bi bi-copy"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="porsis-data-tile">
                                <span class="tile-label">NISN (Nasional)</span>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <span class="tile-value font-monospace">{{ $student->nisn ?: '-' }}</span>
                                    @if($student->nisn)
                                        <button type="button" class="btn p-0 border-0 copy-btn text-muted hover-purple" data-clipboard-text="{{ $student->nisn }}" title="Salin NISN">
                                            <i class="bi bi-copy"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Nomor Akta Kelahiran</span>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <span class="tile-value font-monospace">{{ $student->birth_cert_no ?: '-' }}</span>
                                    @if($student->birth_cert_no)
                                        <button type="button" class="btn p-0 border-0 copy-btn text-muted hover-purple" data-clipboard-text="{{ $student->birth_cert_no }}" title="Salin No Akta">
                                            <i class="bi bi-copy"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Kontak & Domisili Tempat Tinggal -->
                <div class="card border-0 rounded-4 shadow-sm bg-white p-3.5 p-md-4" style="border: 1px solid #ECE7F5 !important;">
                    <div class="d-flex align-items-center gap-2 pb-2 mb-3 border-bottom">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; background: #0284C7; font-size: 0.95rem;">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Kontak & Domisili Tempat Tinggal</h6>
                            <small class="text-muted">Alamat domisili lengkap dan nomor narahubung calon murid</small>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">No. WhatsApp / Telepon</span>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <span class="tile-value">{{ $student->phone ?: '-' }}</span>
                                    @if($studentWa)
                                        <a href="https://wa.me/{{ $studentWa }}" target="_blank" class="btn btn-sm btn-success rounded-pill px-2.5 py-0.5 text-white" style="font-size: 0.74rem;">
                                            <i class="bi bi-whatsapp me-1"></i> Chat
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Alamat Email</span>
                                <div class="tile-value mt-1">{{ $student->email ?: '-' }}</div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Status Tempat Tinggal Anak</span>
                                <div class="mt-1">
                                    <span class="badge rounded-pill bg-light text-dark border px-2.5 py-1 fw-semibold">
                                        <i class="bi bi-house-door-fill text-success me-1"></i>{{ $student->residence_type ?: 'Bersama Orang Tua' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="p-3 rounded-3" style="background:#FAF8FC; border: 1px solid #ECE7F5;">
                                <span class="tile-label d-block mb-1">Alamat Tempat Tinggal Lengkap</span>
                                <p class="fw-bold text-dark mb-2 lh-base fs-6">{{ $student->address ?: '-' }}</p>
                                <div class="row g-2 pt-2 border-top border-light-subtle">
                                    <div class="col-6 col-md-3">
                                        <span class="text-muted small d-block">RT / RW</span>
                                        <span class="fw-semibold text-dark">{{ $student->rt_rw ?: '-' }}</span>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <span class="text-muted small d-block">Kelurahan / Desa</span>
                                        <span class="fw-semibold text-dark">{{ $student->kelurahan ?: '-' }}</span>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <span class="text-muted small d-block">Kecamatan</span>
                                        <span class="fw-semibold text-dark">{{ $student->kecamatan ?: '-' }}</span>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <span class="text-muted small d-block">Kode Pos</span>
                                        <span class="fw-semibold text-dark">{{ $student->postal_code ?: '-' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Metrik Fisik & Mobilitas -->
                <div class="card border-0 rounded-4 shadow-sm bg-white p-3.5 p-md-4" style="border: 1px solid #ECE7F5 !important;">
                    <div class="d-flex align-items-center gap-2 pb-2 mb-3 border-bottom">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; background: #10B981; font-size: 0.95rem;">
                            <i class="bi bi-heart-pulse-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Data Fisik & Transportasi</h6>
                            <small class="text-muted">Kondisi fisik anak dan moda transportasi menuju sekolah</small>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <div class="porsis-metric-card text-center p-3 rounded-3 bg-light border">
                                <i class="bi bi-speedometer2 text-success fs-4 d-block mb-1"></i>
                                <span class="tile-label">Berat Badan</span>
                                <span class="fw-bold text-dark fs-5 d-block mt-1">{{ $student->weight ? $student->weight . ' kg' : '-' }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="porsis-metric-card text-center p-3 rounded-3 bg-light border">
                                <i class="bi bi-arrows-vertical text-info fs-4 d-block mb-1"></i>
                                <span class="tile-label">Tinggi Badan</span>
                                <span class="fw-bold text-dark fs-5 d-block mt-1">{{ $student->height ? $student->height . ' cm' : '-' }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="porsis-metric-card text-center p-3 rounded-3 bg-light border">
                                <i class="bi bi-signpost-2 text-warning fs-4 d-block mb-1"></i>
                                <span class="tile-label">Jarak ke Sekolah</span>
                                <span class="fw-bold text-dark fs-5 d-block mt-1">{{ $student->distance_to_school !== null ? $student->distance_to_school . ' km' : '-' }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="porsis-metric-card text-center p-3 rounded-3 bg-light border">
                                <i class="bi bi-car-front-fill text-purple fs-4 d-block mb-1"></i>
                                <span class="tile-label">Moda Transportasi</span>
                                <span class="fw-bold text-dark fs-6 d-block mt-1 text-truncate" title="{{ $student->transport_mode ?: '-' }}">{{ $student->transport_mode ?: '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Riwayat Pendidikan & Silsilah Keluarga -->
                <div class="card border-0 rounded-4 shadow-sm bg-white p-3.5 p-md-4" style="border: 1px solid #ECE7F5 !important;">
                    <div class="d-flex align-items-center gap-2 pb-2 mb-3 border-bottom">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; background: #8B5CF6; font-size: 0.95rem;">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Riwayat Pendidikan & Data Tambahan</h6>
                            <small class="text-muted">Asal sekolah sebelumnya dan keterangan keluarga murid</small>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Asal Sekolah Sebelumnya</span>
                                <span class="tile-value mt-1">{{ $student->previous_school ?: '-' }}</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Nomor Seri Ijazah</span>
                                <span class="tile-value mt-1 font-monospace">{{ $student->ijazah_no ?: '-' }}</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Nomor KKS (Jika Ada)</span>
                                <span class="tile-value mt-1 font-monospace">{{ $student->kks_no ?: '-' }}</span>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Urutan Anak</span>
                                <span class="tile-value mt-1">Anak Ke-{{ $student->child_order ?: '1' }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Jumlah Saudara Kandung</span>
                                <span class="tile-value mt-1">{{ $student->siblings_count ?? '0' }} Orang</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Nama Kakek Kandung</span>
                                <span class="tile-value mt-1">{{ $student->grandfather_name ?: '-' }}</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Cita-Cita Murid</span>
                                <span class="tile-value mt-1">
                                    @if($student->aspiration)
                                        <span class="badge bg-purple-subtle text-purple border px-2.5 py-1" style="background:#F3E8FF;color:#6B2D8C;border-color:#E9D8FD !important;">
                                            <i class="bi bi-star-fill text-warning me-1"></i>{{ $student->aspiration }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- TAB 2: DATA ORANG TUA & WALI                             -->
        <!-- ======================================================== -->
        <div class="tab-pane fade" id="tab-ortu" role="tabpanel" aria-labelledby="tab-ortu-btn">
            <div class="porsis-cards-stack">
                <!-- 2 Kartu Berdampingan: Ayah & Ibu Kandung -->
                <div class="row g-4">
                    <!-- BIODATA AYAH KANDUNG -->
                    <div class="col-12 col-lg-6">
                        <div class="card border-0 rounded-4 shadow-sm bg-white h-100 p-3.5 p-md-4 position-relative" style="border: 1px solid #ECE7F5 !important;">
                            <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 36px; height: 36px; background: #0284C7; font-size: 1.1rem;">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold text-dark mb-0 fs-6">Biodata Ayah Kandung</h5>
                                        <small class="text-muted">Data identitas, pekerjaan, dan kontak ayah</small>
                                    </div>
                                </div>
                                <span class="badge rounded-pill px-3 py-1 fw-bold text-primary" style="background: #EFF6FF; border: 1px solid #BFDBFE;">
                                    Ayah Kandung
                                </span>
                            </div>

                            <div class="d-flex flex-column gap-3">
                                <div class="porsis-data-tile">
                                    <span class="tile-label">Nama Lengkap Ayah</span>
                                    <span class="tile-value fs-6 mt-1 text-dark">{{ $student->father_name }}</span>
                                </div>

                                <div class="porsis-data-tile">
                                    <span class="tile-label">NIK Ayah (16 Digit)</span>
                                    <div class="d-flex align-items-center justify-content-between mt-1">
                                        <span class="tile-value font-monospace">{{ $student->father_nik ?: '-' }}</span>
                                        @if($student->father_nik)
                                            <button type="button" class="btn p-0 border-0 copy-btn text-muted hover-purple" data-clipboard-text="{{ $student->father_nik }}" title="Salin NIK">
                                                <i class="bi bi-copy"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-6">
                                        <div class="porsis-data-tile h-100">
                                            <span class="tile-label">Tanggal Lahir</span>
                                            <span class="tile-value mt-1">
                                                {{ $student->father_birth_date?->translatedFormat('d F Y') ?: '-' }}
                                            </span>
                                            @if($fatherAge)
                                                <span class="text-muted small d-block mt-0.5">({{ $fatherAge }})</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="porsis-data-tile h-100">
                                            <span class="tile-label">Pendidikan Terakhir</span>
                                            <div class="mt-1">
                                                <span class="badge bg-light text-dark border px-2.5 py-1 fw-bold">{{ $student->father_education ?: '-' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="porsis-data-tile">
                                    <span class="tile-label">Nomor HP / WhatsApp Ayah</span>
                                    <div class="d-flex align-items-center justify-content-between mt-1">
                                        <span class="tile-value">{{ $student->father_phone ?: '-' }}</span>
                                        @if($fatherWa)
                                            <a href="https://wa.me/{{ $fatherWa }}" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 py-1 text-white fw-semibold" style="font-size: 0.76rem;">
                                                <i class="bi bi-whatsapp me-1"></i> Chat WhatsApp
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-6">
                                        <div class="porsis-data-tile h-100">
                                            <span class="tile-label">Pekerjaan Ayah</span>
                                            <span class="tile-value mt-1">{{ $student->father_job ?: '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="porsis-data-tile h-100" style="background:#F0FDF4; border-color:#BBF7D0;">
                                            <span class="tile-label text-success-emphasis">Penghasilan Bulanan</span>
                                            <span class="tile-value mt-1 text-success fs-6">{{ $formatIncome($student->father_income) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BIODATA IBU KANDUNG -->
                    <div class="col-12 col-lg-6">
                        <div class="card border-0 rounded-4 shadow-sm bg-white h-100 p-3.5 p-md-4 position-relative" style="border: 1px solid #ECE7F5 !important;">
                            <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 36px; height: 36px; background: #EC4899; font-size: 1.1rem;">
                                        <i class="bi bi-heart-fill"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold text-dark mb-0 fs-6">Biodata Ibu Kandung</h5>
                                        <small class="text-muted">Data identitas, pekerjaan, dan kontak ibu</small>
                                    </div>
                                </div>
                                <span class="badge rounded-pill px-3 py-1 fw-bold text-danger" style="background: #FDF2F8; border: 1px solid #FBCFE8;">
                                    Ibu Kandung
                                </span>
                            </div>

                            <div class="d-flex flex-column gap-3">
                                <div class="porsis-data-tile">
                                    <span class="tile-label">Nama Lengkap Ibu</span>
                                    <span class="tile-value fs-6 mt-1 text-dark">{{ $student->mother_name }}</span>
                                </div>

                                <div class="porsis-data-tile">
                                    <span class="tile-label">NIK Ibu (16 Digit)</span>
                                    <div class="d-flex align-items-center justify-content-between mt-1">
                                        <span class="tile-value font-monospace">{{ $student->mother_nik ?: '-' }}</span>
                                        @if($student->mother_nik)
                                            <button type="button" class="btn p-0 border-0 copy-btn text-muted hover-purple" data-clipboard-text="{{ $student->mother_nik }}" title="Salin NIK">
                                                <i class="bi bi-copy"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-6">
                                        <div class="porsis-data-tile h-100">
                                            <span class="tile-label">Tanggal Lahir</span>
                                            <span class="tile-value mt-1">
                                                {{ $student->mother_birth_date?->translatedFormat('d F Y') ?: '-' }}
                                            </span>
                                            @if($motherAge)
                                                <span class="text-muted small d-block mt-0.5">({{ $motherAge }})</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="porsis-data-tile h-100">
                                            <span class="tile-label">Pendidikan Terakhir</span>
                                            <div class="mt-1">
                                                <span class="badge bg-light text-dark border px-2.5 py-1 fw-bold">{{ $student->mother_education ?: '-' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="porsis-data-tile">
                                    <span class="tile-label">Nomor HP / WhatsApp Ibu</span>
                                    <div class="d-flex align-items-center justify-content-between mt-1">
                                        <span class="tile-value">{{ $student->mother_phone ?: '-' }}</span>
                                        @if($motherWa)
                                            <a href="https://wa.me/{{ $motherWa }}" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 py-1 text-white fw-semibold" style="font-size: 0.76rem;">
                                                <i class="bi bi-whatsapp me-1"></i> Chat WhatsApp
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-6">
                                        <div class="porsis-data-tile h-100">
                                            <span class="tile-label">Pekerjaan Ibu</span>
                                            <span class="tile-value mt-1">{{ $student->mother_job ?: '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="porsis-data-tile h-100" style="background:#F0FDF4; border-color:#BBF7D0;">
                                            <span class="tile-label text-success-emphasis">Penghasilan Bulanan</span>
                                            <span class="tile-value mt-1 text-success fs-6">{{ $formatIncome($student->mother_income) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KARTU WALI MURID (OPSIONAL) -->
                <div class="card border-0 rounded-4 shadow-sm bg-white p-3.5 p-md-4" style="border: 1px solid #ECE7F5 !important;">
                    <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; background: #64748B; font-size: 0.95rem;">
                                <i class="bi bi-person-heart"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0">Biodata Wali Murid (Opsional)</h6>
                                <small class="text-muted">Data penanggung jawab jika calon murid tidak tinggal bersama orang tua</small>
                            </div>
                        </div>
                        <span class="badge rounded-pill bg-light text-muted border px-2.5 py-1">
                            {{ $student->guardian_name ? 'Tercatat Wali' : 'Tidak Ada Wali' }}
                        </span>
                    </div>

                    @if($student->guardian_name || $student->guardian_nik)
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <div class="porsis-data-tile">
                                    <span class="tile-label">Hubungan dengan Murid</span>
                                    <span class="tile-value mt-1 text-purple fw-bold">{{ $student->guardian_relation ?: 'Wali' }}</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="porsis-data-tile">
                                    <span class="tile-label">Nama Lengkap Wali</span>
                                    <span class="tile-value mt-1">{{ $student->guardian_name }}</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="porsis-data-tile">
                                    <span class="tile-label">NIK Wali</span>
                                    <div class="d-flex align-items-center justify-content-between mt-1">
                                        <span class="tile-value font-monospace">{{ $student->guardian_nik ?: '-' }}</span>
                                        @if($student->guardian_nik)
                                            <button type="button" class="btn p-0 border-0 copy-btn text-muted hover-purple" data-clipboard-text="{{ $student->guardian_nik }}" title="Salin NIK">
                                                <i class="bi bi-copy"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-3">
                                <div class="porsis-data-tile">
                                    <span class="tile-label">Tanggal Lahir</span>
                                    <span class="tile-value mt-1">{{ $student->guardian_birth_date?->translatedFormat('d F Y') ?: '-' }}</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-3">
                                <div class="porsis-data-tile">
                                    <span class="tile-label">Nomor HP / WhatsApp</span>
                                    <span class="tile-value mt-1">{{ $student->guardian_phone ?: '-' }}</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-3">
                                <div class="porsis-data-tile">
                                    <span class="tile-label">Pendidikan Terakhir</span>
                                    <span class="tile-value mt-1">{{ $student->guardian_education ?: '-' }}</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-3">
                                <div class="porsis-data-tile">
                                    <span class="tile-label">Pekerjaan & Penghasilan</span>
                                    <span class="tile-value mt-1">{{ $student->guardian_job ?: '-' }} ({{ $formatIncome($student->guardian_income) }})</span>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="p-3.5 rounded-3 text-center bg-light border border-dashed text-muted" style="border-color: #E2E8F0 !important;">
                            <i class="bi bi-shield-check text-success fs-3 d-block mb-1"></i>
                            <div class="fw-semibold text-dark small">Calon murid tercatat tinggal bersama Orang Tua.</div>
                            <small class="text-secondary">Data wali murid tidak perlu diisi.</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- TAB 3: RIWAYAT & INTEGRASI PPDB PORMIN                    -->
        <!-- ======================================================== -->
        <div class="tab-pane fade" id="tab-ppdb" role="tabpanel" aria-labelledby="tab-ppdb-btn">
            <div class="porsis-cards-stack">
                <div class="card border-0 rounded-4 shadow-sm bg-white p-3.5 p-md-4" style="border: 1px solid #ECE7F5 !important;">
                    <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; background: #6B2D8C; font-size: 0.95rem;">
                                <i class="bi bi-link-45deg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0">Integrasi Pendaftaran PORMIN</h6>
                                <small class="text-muted">Riwayat data awal pendaftaran saat calon murid mendaftar PPDB Online</small>
                            </div>
                        </div>

                        <span class="badge rounded-pill px-3 py-1.5 fw-bold bg-success text-white">
                            <i class="bi bi-check2-circle me-1"></i>Status: {{ $registration->status }}
                        </span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Nomor Registrasi PORMIN</span>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <span class="tile-value font-monospace fw-bold text-purple" style="color: #6B2D8C;">
                                        {{ $registration->registration_number }}
                                    </span>
                                    <a href="{{ route('registration.result', $registration->registration_number) }}" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-0.5" style="font-size: 0.74rem;">
                                        Bukti <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Waktu Registrasi Masuk</span>
                                <span class="tile-value mt-1">{{ $registration->created_at?->translatedFormat('d F Y, H:i') }} WIB</span>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Validasi Usia Seleksi</span>
                                <span class="tile-value mt-1">
                                    {{ $registration->age_years ?? '-' }} Thn {{ $registration->age_months ?? '-' }} Bln
                                    <span class="badge bg-success-subtle text-success border border-success-subtle ms-1">Memenuhi</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 rounded-3 bg-light border d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <span class="fw-bold text-dark d-block">Dokumen Surat & Bukti Pendaftaran</span>
                            <small class="text-muted">Unduh arsip cetak pendaftaran awal calon murid</small>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <a href="{{ route('registration.pdf', $registration->registration_number) }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3 shadow-2xs">
                                <i class="bi bi-file-pdf me-1"></i> Cetak Bukti PDF
                            </a>
                            @if($registration->observation_date)
                                <a href="{{ route('registration.observation-pdf', $registration->registration_number) }}" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 text-white shadow-2xs">
                                    <i class="bi bi-file-text me-1"></i> Surat Observasi
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Timeline Riwayat Perubahan Status -->
                <div class="card border-0 rounded-4 shadow-sm bg-white p-3.5 p-md-4" style="border: 1px solid #ECE7F5 !important;">
                    <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-clock-history text-purple" style="color: #6B2D8C;"></i>
                        <span>Riwayat Perkembangan Seleksi Calon Murid</span>
                    </h6>

                    <div class="porsis-timeline">
                        @forelse($registration->histories->sortBy('id') as $h)
                            <div class="porsis-timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-1">
                                        <span class="fw-bold text-dark">{{ $h->new_status }}</span>
                                        <small class="text-muted">{{ $h->created_at?->translatedFormat('d M Y, H:i') }} WIB</small>
                                    </div>
                                    @if($h->note)
                                        <div class="small text-secondary mt-1 p-2 rounded-2 bg-light border">{{ $h->note }}</div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="porsis-timeline-item">
                                <div class="timeline-dot active"></div>
                                <div class="timeline-content">
                                    <div class="fw-bold text-dark">Pendaftaran Baru ({{ $registration->status }})</div>
                                    <small class="text-muted">{{ $registration->created_at?->translatedFormat('d M Y, H:i') }} WIB</small>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('head')
<style>
    /* Wrapper & Spacing Antar Card */
    .porsis-cards-stack {
        display: flex;
        flex-direction: column;
        gap: 1.5rem !important; /* Jarak lega 24px antar card detail */
    }
    @media (max-width: 767.98px) {
        .porsis-cards-stack {
            gap: 1.15rem !important;
        }
    }

    /* Info Chips */
    .porsis-info-chip {
        display: inline-flex;
        align-items: center;
        background: #FAF8FC;
        border: 1px solid #ECE7F5;
        border-radius: 999px;
        padding: 0.25rem 0.75rem;
        font-size: 0.78rem;
        color: #475569;
    }
    .porsis-info-chip strong {
        color: #1F1626;
        margin-left: 0.2rem;
    }

    /* Structured Data Tiles */
    .porsis-data-tile {
        background: #FAF8FC;
        border: 1px solid #F1EAFA;
        border-radius: 0.85rem;
        padding: 0.75rem 0.95rem;
        transition: all 0.2s ease;
    }
    .porsis-data-tile:hover {
        border-color: #D8B4FE;
        background: #FCFAFF;
    }
    .porsis-data-tile .tile-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .porsis-data-tile .tile-value {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        color: #1F1626;
        line-height: 1.35;
    }

    /* Metric Cards */
    .porsis-metric-card {
        border-color: #F1EAFA !important;
        background: #FAF8FC !important;
        border-radius: 0.85rem;
        transition: all 0.2s ease;
    }
    .porsis-metric-card:hover {
        border-color: #D8B4FE !important;
        background: #FFFFFF !important;
        box-shadow: 0 4px 12px rgba(107, 45, 140, 0.06);
    }

    /* Nav Pills */
    .tab-content > .tab-pane {
        display: none !important;
    }
    .tab-content > .tab-pane.active {
        display: block !important;
    }

    .nav-pills .nav-link {
        color: #475569;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        transition: all 0.2s ease;
    }
    .nav-pills .nav-link:hover {
        color: #6B2D8C;
        background: #FAF5FF;
        border-color: #E9D8FD;
    }
    .nav-pills .nav-link.active {
        background: linear-gradient(135deg, #3A154F 0%, #6B2D8C 100%) !important;
        color: #FFFFFF !important;
        border-color: transparent !important;
        box-shadow: 0 4px 12px rgba(107, 45, 140, 0.25) !important;
    }

    /* Timeline */
    .porsis-timeline {
        position: relative;
        padding-left: 1.5rem;
    }
    .porsis-timeline::before {
        content: '';
        position: absolute;
        left: 6px;
        top: 8px;
        bottom: 8px;
        width: 2px;
        background: #E2E8F0;
    }
    .porsis-timeline-item {
        position: relative;
        padding-bottom: 1.25rem;
    }
    .porsis-timeline-item:last-child {
        padding-bottom: 0;
    }
    .timeline-dot {
        position: absolute;
        left: -1.5rem;
        top: 4px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #6B2D8C;
        border: 2px solid #FFFFFF;
        box-shadow: 0 0 0 2px #E9D8FD;
    }

    /* Print Stylesheet */
    @media print {
        .navbar, .footer, .btn, .porsis-nav-container, a[href] {
            display: none !important;
        }
        .container {
            max-width: 100% !important;
            padding: 0 !important;
        }
        .card {
            box-shadow: none !important;
            border: 1px solid #ccc !important;
            page-break-inside: avoid;
            margin-bottom: 1rem !important;
        }
        .tab-content > .tab-pane {
            display: block !important;
            opacity: 1 !important;
            margin-bottom: 1.5rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Copy to clipboard helper
        const copyBtns = document.querySelectorAll('.copy-btn');
        copyBtns.forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const text = this.getAttribute('data-clipboard-text');
                if (text && navigator.clipboard) {
                    navigator.clipboard.writeText(text).then(() => {
                        const originalHtml = this.innerHTML;
                        this.innerHTML = '<i class="bi bi-check2 text-success" style="font-size: 0.9rem;"></i>';
                        setTimeout(() => {
                            this.innerHTML = originalHtml;
                        }, 1800);
                    });
                }
            });
        });

        // Auto-scroll saat ganti tab agar posisi selalu pas
        const tabTriggerList = document.querySelectorAll('#porsisPublicTab button[data-bs-toggle="pill"]');
        tabTriggerList.forEach(tabTriggerEl => {
            tabTriggerEl.addEventListener('shown.bs.tab', function () {
                const navBar = document.getElementById('porsisPublicTab');
                if (navBar) {
                    const rect = navBar.getBoundingClientRect();
                    if (rect.top < 70) {
                        window.scrollTo({
                            top: window.pageYOffset + rect.top - 80,
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });
    });
</script>
@endpush
@endsection
