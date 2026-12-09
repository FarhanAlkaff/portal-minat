@extends('layouts.admin')
@section('title', 'PORSIS - Biodata ' . $student->full_name)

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

<div class="porsis-detail-wrapper pb-4">
    <!-- Top Action Bar & Breadcrumbs -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 shadow-2xs bg-white">
                <i class="bi bi-arrow-left me-1"></i> Data Siswa PORSIS
            </a>
            <span class="badge rounded-pill px-3 py-1.5 fw-bold" style="background:#F3E8FF;border:1px solid #E9D8FD;color:#6B2D8C;font-size:0.75rem;">
                <i class="bi bi-mortarboard-fill me-1"></i> BUKU INDUK SISWA
            </span>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3.5 py-1.5 bg-white shadow-2xs fw-semibold" data-bs-toggle="modal" data-bs-target="#modalPromoteStudent" title="Lanjutkan murid ini ke jenjang atas dengan NIS baru">
                <i class="bi bi-arrow-up-right-circle me-1"></i> Lanjut Grade Atas
            </button>
            <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-azhar btn-sm rounded-pill px-3.5 py-1.5 shadow-sm text-white fw-semibold">
                <i class="bi bi-pencil-square me-1"></i> Edit Biodata
            </a>
            <a href="{{ route('admin.students.print', $student->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3.5 py-1.5 bg-white shadow-2xs">
                <i class="bi bi-printer me-1"></i> Cetak Dokumen
            </a>
            @if($student->registration)
                <a href="{{ route('admin.registrations.show', $student->registration->id) }}" class="btn btn-light btn-sm rounded-pill px-3.5 py-1.5 border shadow-2xs" title="Lihat Pendaftaran PORMIN Asal">
                    <i class="bi bi-box-arrow-up-right me-1"></i> PORMIN ({{ $student->registration->registration_number }})
                </a>
            @endif
            @if($mainWa)
                <a href="https://wa.me/{{ $mainWa }}?text=Halo%20Bapak/Ibu%20Wali%20Murid%20{{ urlencode($student->full_name) }},%20kami%20dari%20Al-Azhar%20Cairo%20Palembang" target="_blank" class="btn btn-success btn-sm rounded-pill px-3.5 py-1.5 shadow-2xs text-white fw-semibold">
                    <i class="bi bi-whatsapp me-1"></i> Chat WhatsApp
                </a>
            @endif
        </div>
    </div>

    <!-- Alert Sukses -->
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-4 shadow-sm p-3 mb-0 d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill fs-5 text-success"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Modern Executive Profile Hero Card -->
    <div class="card border-0 rounded-4 shadow-sm bg-white p-3.5 p-md-4 position-relative overflow-hidden" style="border: 1px solid #ECE7F5 !important;">
        <div class="row align-items-center g-3.5">
            <!-- Foto Profil Siswa -->
            <div class="col-12 col-sm-auto text-center text-sm-start">
                <div class="d-inline-flex flex-column align-items-center">
                    <div class="rounded-4 border overflow-hidden bg-light shadow-2xs d-flex align-items-center justify-content-center position-relative" style="width: 105px; height: 130px; border-color: #E2E8F0 !important;">
                        @if($student->photo)
                            <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->full_name }}" class="w-100 h-100 object-fit-cover">
                        @else
                            <div class="text-center p-2 text-muted">
                                <i class="bi bi-person-fill text-secondary" style="font-size: 3.2rem; opacity: 0.35;"></i>
                                <div style="font-size: 0.65rem;" class="text-muted fw-semibold">Belum Ada Foto</div>
                            </div>
                        @endif
                    </div>
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 mt-2 shadow-2xs d-inline-flex align-items-center gap-1 text-purple fw-semibold" style="font-size: 0.72rem; color: #6B2D8C; background: #FAF5FF; border-color: #E9D8FD !important;" data-bs-toggle="modal" data-bs-target="#modalPhoto">
                        <i class="bi bi-camera-fill"></i>
                        <span>Ganti Foto</span>
                    </button>
                </div>
            </div>

            <!-- Identitas Pokok & Badge Terorganisir -->
            <div class="col-12 col-sm">
                <!-- Badges Row: 1 Baris Rapi & Presisi -->
                <div class="d-flex align-items-center gap-1.5 flex-wrap mb-2">
                    <!-- NIS / No Induk -->
                    <span class="badge rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="background: linear-gradient(135deg, #3A154F 0%, #6B2D8C 100%); color: #fff; font-size: 0.82rem; letter-spacing: 0.02em;">
                        <i class="bi bi-person-badge"></i>
                        <span>NIS: {{ $student->student_number ?: '-' }}</span>
                        @if($student->student_number)
                            <button type="button" class="btn p-0 text-white opacity-75 hover-opacity-100 border-0 ms-1 copy-btn" data-clipboard-text="{{ $student->student_number }}" title="Salin NIS">
                                <i class="bi bi-copy" style="font-size: 0.75rem;"></i>
                            </button>
                        @endif
                    </span>

                    <x-grade-badge :grade="$student->grade" />
                    <span class="badge bg-light text-dark border px-2.5 py-1 fw-medium" style="font-size: 0.75rem;">
                        <i class="bi bi-geo-alt me-1 text-muted"></i>{{ $student->campus?->name ?? '-' }}
                    </span>
                    <span class="badge bg-light text-dark border px-2.5 py-1 fw-medium" style="font-size: 0.75rem;">
                        <i class="bi bi-calendar-event me-1 text-muted"></i>TA {{ $student->academicYear?->name ?? '-' }}
                    </span>

                    <!-- Gender Badge -->
                    @if($student->gender === 'L')
                        <span class="badge rounded-pill px-2.5 py-1 fw-semibold text-primary" style="background: #EFF6FF; border: 1px solid #BFDBFE; font-size: 0.75rem;">
                            <i class="bi bi-gender-male me-1"></i>Laki-laki
                        </span>
                    @else
                        <span class="badge rounded-pill px-2.5 py-1 fw-semibold" style="background: #FDF2F8; color: #DB2777; border: 1px solid #FBCFE8; font-size: 0.75rem;">
                            <i class="bi bi-gender-female me-1"></i>Perempuan
                        </span>
                    @endif

                    <!-- Status Siswa -->
                    <span class="badge rounded-pill px-2.5 py-1 fw-semibold text-success" style="background: #ECFDF5; border: 1px solid #A7F3D0; font-size: 0.75rem;">
                        <i class="bi bi-check-circle-fill me-1"></i>{{ $student->status ?: 'Aktif' }}
                    </span>
                </div>

                <!-- Nama Lengkap Murid -->
                <h1 class="h3 fw-bold mb-2 text-dark" style="font-family: 'Arsenica Antiqua', Georgia, serif; letter-spacing: -0.01em;">
                    {{ $student->full_name }}
                </h1>

                <!-- Info Chips Sejajar -->
                <div class="d-flex flex-wrap align-items-center gap-2">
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
                <div class="rounded-4 p-3 d-flex flex-column gap-2 text-center text-md-start" style="background: #FAF8FC; border: 1px solid #ECE7F5; min-width: 220px;">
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
                            <i class="bi bi-check2-all text-success me-1"></i>Semua data pokok & ortu terisi
                        @else
                            <i class="bi bi-exclamation-circle text-warning me-1"></i>Lengkapi sisa kolom wajib
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Nav Tabs Modern (Pill Navigation) -->
    <div class="bg-white p-2 rounded-4 shadow-sm border d-flex align-items-center justify-content-between flex-wrap gap-2" style="border-color: #ECE7F5 !important;">
        <ul class="nav nav-pills gap-1.5 mb-0" id="porsisDetailTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill px-3.5 py-2 fw-bold d-inline-flex align-items-center gap-2" id="tab-siswa-btn" data-bs-toggle="pill" data-bs-target="#tab-siswa" type="button" role="tab" aria-controls="tab-siswa" aria-selected="true" style="font-size: 0.84rem;">
                    <i class="bi bi-person-badge-fill"></i>
                    <span>1. Biodata Pribadi Siswa</span>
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
                    <span>3. Riwayat Seleksi & PORMIN</span>
                </button>
            </li>
        </ul>

        <div class="text-muted small px-2 d-none d-md-block">
            <i class="bi bi-shield-check text-success me-1"></i>Arsip Data Buku Induk Sekolah
        </div>
    </div>

    <!-- Tab Content Panels -->
    <div class="tab-content" id="porsisDetailTabContent">
        <!-- ======================================================== -->
        <!-- TAB 1: BIODATA PRIBADI SISWA (BERSIH, LEGA & INFORMATIF) -->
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
                            <span class="fw-bold text-dark fs-5 d-block mt-1">{{ $student->distance_to_school ? $student->distance_to_school . ' km' : '-' }}</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="porsis-metric-card text-center p-3 rounded-3 bg-light border">
                            <i class="bi bi-car-front text-primary fs-4 d-block mb-1"></i>
                            <span class="tile-label">Moda Transportasi</span>
                            <span class="fw-bold text-dark fs-6 d-block mt-1">{{ $student->transport_mode ?: '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Riwayat Pendidikan Sebelumnya & Keluarga -->
            <div class="card border-0 rounded-4 shadow-sm bg-white p-3.5 p-md-4" style="border: 1px solid #ECE7F5 !important;">
                <div class="d-flex align-items-center gap-2 pb-2 mb-3 border-bottom">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; background: #8B5CF6; font-size: 0.95rem;">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Riwayat Pendidikan Sebelumnya & Data Keluarga</h6>
                        <small class="text-muted">Asal sekolah, nomor ijazah, dan silsilah keluarga anak</small>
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
                            <span class="tile-label">Nomor KKS (Kartu Keluarga Sejahtera)</span>
                            <span class="tile-value mt-1 font-monospace">{{ $student->kks_no ?: '-' }}</span>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="porsis-data-tile">
                            <span class="tile-label">Urutan Anak & Bersaudara</span>
                            <span class="tile-value mt-1">Anak Ke-{{ $student->child_order ?: '1' }} dari {{ $student->siblings_count }} Bersaudara</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="porsis-data-tile">
                            <span class="tile-label">Nama Kakek Kandung</span>
                            <span class="tile-value mt-1">{{ $student->grandfather_name ?: '-' }}</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="porsis-data-tile">
                            <span class="tile-label">Cita-Cita Calon Murid</span>
                            <div class="mt-1">
                                <span class="badge rounded-pill bg-azhar text-white px-3 py-1 fw-bold" style="background:#6B2D8C; font-size:0.8rem;">
                                    <i class="bi bi-star-fill me-1" style="font-size:0.7rem;"></i>{{ $student->aspiration ?: '-' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- TAB 2: DATA ORANG TUA & WALI (LEGA, SEJAJAR & EKSEKUTIF) -->
        <!-- ======================================================== -->
        <div class="tab-pane fade" id="tab-ortu" role="tabpanel" aria-labelledby="tab-ortu-btn">
            <div class="porsis-cards-stack">
            <!-- 2 Kartu Berdampingan Penuh: Ayah & Ibu (Masing-masing 6 Kolom Penuh) -->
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
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background: #64748B; font-size: 1rem;">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Biodata Wali Murid (Opsional)</h6>
                            <small class="text-muted">Hanya diisi jika calon murid tidak tinggal bersama orang tua kandung</small>
                        </div>
                    </div>
                    <span class="badge rounded-pill px-3 py-1 fw-bold bg-light text-muted border">
                        {{ !empty($student->guardian_name) ? 'Ada Data Wali' : 'Tinggal Bersama Orang Tua' }}
                    </span>
                </div>

                @if(!empty($student->guardian_name))
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Nama Lengkap Wali</span>
                                <span class="tile-value mt-1">{{ $student->guardian_name }} ({{ $student->guardian_relation ?: 'Wali' }})</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">NIK Wali</span>
                                <span class="tile-value font-monospace mt-1">{{ $student->guardian_nik ?: '-' }}</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Nomor HP / WA Wali</span>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <span class="tile-value">{{ $student->guardian_phone ?: '-' }}</span>
                                    @if($guardianWa)
                                        <a href="https://wa.me/{{ $guardianWa }}" target="_blank" class="badge rounded-pill bg-success text-white text-decoration-none px-2.5 py-1">
                                            <i class="bi bi-whatsapp"></i> Chat
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Tanggal Lahir Wali</span>
                                <span class="tile-value mt-1">{{ $student->guardian_birth_date?->translatedFormat('d F Y') ?: '-' }}</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Pendidikan Terakhir</span>
                                <span class="tile-value mt-1">{{ $student->guardian_education ?: '-' }}</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Pekerjaan & Penghasilan</span>
                                <span class="tile-value mt-1">{{ $student->guardian_job ?: '-' }} • <span class="text-success">{{ $formatIncome($student->guardian_income) }}</span></span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="p-3.5 rounded-3 text-center bg-light border border-dashed text-muted">
                        <i class="bi bi-house-heart-fill text-success fs-3 d-block mb-1"></i>
                        <span class="fw-semibold text-dark d-block">Status: {{ $student->residence_type ?: 'Bersama Orang Tua Kandung' }}</span>
                        <small class="text-muted">Calon murid tinggal bersama orang tua kandung sehingga pengisian data wali tidak diwajibkan.</small>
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

                    @if($student->registration)
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold bg-success text-white">
                            <i class="bi bi-check2-circle me-1"></i>Status: {{ $student->registration->status }}
                        </span>
                    @endif
                </div>

                @if($student->registration)
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Nomor Registrasi PORMIN</span>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <span class="tile-value font-monospace fw-bold text-purple" style="color: #6B2D8C;">
                                        {{ $student->registration->registration_number }}
                                    </span>
                                    <a href="{{ route('admin.registrations.show', $student->registration->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-0.5" style="font-size: 0.74rem;">
                                        Lihat Detail <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Waktu Registrasi Masuk</span>
                                <span class="tile-value mt-1">{{ $student->registration->created_at?->translatedFormat('d F Y, H:i') }} WIB</span>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <div class="porsis-data-tile">
                                <span class="tile-label">Validasi Usia Seleksi</span>
                                <span class="tile-value mt-1">
                                    {{ $student->registration->age_years ?? '-' }} Thn {{ $student->registration->age_months ?? '-' }} Bln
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
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('admin.registrations.pdf', $student->registration->id) }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3 shadow-2xs">
                                <i class="bi bi-file-pdf me-1"></i> Cetak Bukti PDF
                            </a>
                            @if($student->registration->observation_date)
                                <a href="{{ route('admin.registrations.observation-letter', $student->registration->id) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-2xs">
                                    <i class="bi bi-envelope-paper me-1"></i> Surat Observasi PDF
                                </a>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="p-4 rounded-3 text-center bg-light border text-muted">
                        <i class="bi bi-info-circle text-secondary fs-3 d-block mb-1"></i>
                        <span>Data murid ini ditambahkan secara langsung pada Portal Siswa (tidak terhubung dengan nomor registrasi PORMIN).</span>
                    </div>
                @endif
            </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Upload / Ganti Foto Profil -->
<div class="modal fade" id="modalPhoto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('admin.students.photo', $student->id) }}" enctype="multipart/form-data" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-dark" style="font-size: 1rem;">
                    <i class="bi bi-camera-fill text-purple me-1.5" style="color: #6B2D8C;"></i> Edit Foto Profil Siswa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mx-auto rounded-3 border d-flex align-items-center justify-content-center overflow-hidden bg-light mb-3" style="width: 140px; height: 180px;">
                    @if($student->photo)
                        <img src="{{ asset('storage/' . $student->photo) }}" alt="Preview" class="w-100 h-100 object-fit-cover">
                    @else
                        <div class="text-muted">
                            <i class="bi bi-person text-secondary" style="font-size: 4rem; opacity: 0.5;"></i>
                            <div class="small mt-1 text-secondary">Belum Ada Foto</div>
                        </div>
                    @endif
                </div>
                <div class="text-start">
                    <label class="form-label fw-bold small text-dark mb-1">Pilih Berkas Foto Baru</label>
                    <input type="file" name="photo" class="form-control" required accept="image/jpeg,image/png,image/webp">
                    <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">
                        <i class="bi bi-info-circle me-1"></i>Format: JPG, PNG, atau WebP (otomatis dikonversi ke format hemat WebP). Maksimal 3MB.
                    </small>
                </div>
            </div>
            <div class="modal-footer border-top bg-light rounded-bottom-4">
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-azhar rounded-pill px-4 fw-semibold text-white">
                    <i class="bi bi-upload me-1"></i> Simpan Foto WebP
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Promosi / Lanjut Grade Atas -->
<div class="modal fade" id="modalPromoteStudent" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('admin.students.promote', $student->id) }}" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <div class="modal-header border-bottom p-3 px-4" style="background:#FAF7FC;">
                <h5 class="modal-title fw-bold text-dark mb-0"><i class="bi bi-arrow-up-right-circle text-primary me-2"></i>Lanjut ke Grade Atas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="p-3 rounded-3 mb-3 small" style="background:#EFF6FF; border:1px solid #BFDBFE; color:#1E40AF;">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    Seluruh biodata <strong>{{ $student->full_name }}</strong> & orang tua akan otomatis disalin ke jenjang tujuan dengan <strong>NIS baru</strong> sesuai format grade tujuan. Data jenjang lama ({{ $student->grade?->code }}) tetap tersimpan sebagai arsip berstatus <em>Lulus</em>.
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Tahun Ajaran Tujuan <span class="text-danger">*</span></label>
                    <select name="academic_year_id" class="form-select" required>
                        @foreach($academicYears as $ay)
                            <option value="{{ $ay->id }}" {{ $ay->is_active ? 'selected' : '' }}>TA {{ $ay->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Grade / Jenjang Tujuan <span class="text-danger">*</span></label>
                    <select name="grade_id" class="form-select" required>
                        @foreach($grades as $g)
                            <option value="{{ $g->id }}" {{ $g->id == $student->grade_id ? 'disabled' : '' }}>
                                {{ $g->code }} - {{ $g->name }} (Format NIS: {{ $g->nis_format ?: 'PS{YY}-{CAMPUS}-{SEQ}' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-0">
                    <label class="form-label fw-semibold small">Kampus Tujuan <span class="text-danger">*</span></label>
                    <select name="campus_id" class="form-select" required>
                        @foreach($campuses as $c)
                            <option value="{{ $c->id }}" {{ $c->id == $student->campus_id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer border-top p-3 px-4 bg-light">
                <button type="button" class="btn btn-light border rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-azhar rounded-pill px-4 text-white fw-semibold">
                    <i class="bi bi-check2-circle me-1"></i> Proses Lanjut Jenjang
                </button>
            </div>
        </form>
    </div>
</div>

@push('head')
<style>
    /* Wrapper & Spacing Antar Card */
    .porsis-detail-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1.5rem !important; /* Jarak lega 24px antar blok utama */
    }
    .porsis-cards-stack {
        display: flex;
        flex-direction: column;
        gap: 1.5rem !important; /* Jarak lega 24px antar card detail */
    }
    @media (max-width: 767.98px) {
        .porsis-detail-wrapper {
            gap: 1.15rem !important;
        }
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
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Copy to clipboard helper with tooltip feedback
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

        // Pastikan saat ganti tab, posisi halaman otomatis berada rapi di atas (tepat di bawah nav tab)
        const tabTriggerList = document.querySelectorAll('#porsisDetailTab button[data-bs-toggle="pill"]');
        tabTriggerList.forEach(tabTriggerEl => {
            tabTriggerEl.addEventListener('shown.bs.tab', function () {
                const navBar = document.getElementById('porsisDetailTab');
                if (navBar) {
                    const rect = navBar.getBoundingClientRect();
                    // Jika posisi nav bar sudah lewat ke atas viewport, scroll kembali ke nav bar
                    if (rect.top < 70) {
                        window.scrollTo({
                            top: window.pageYOffset + rect.top - 75,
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
