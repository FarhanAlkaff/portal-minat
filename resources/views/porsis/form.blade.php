@extends('layouts.public')
@section('title', 'Lengkapi Formulir Portal Siswa (PORSIS) - ' . $registration->full_name)

@section('content')
<div class="container py-4 py-md-5" style="max-width: 980px;">
    <!-- Breadcrumb & Back Link -->
    <div class="d-flex align-items-center justify-content-between mb-3 text-muted small flex-wrap gap-2">
        <a href="{{ route('registration.result', $registration->registration_number) }}" class="text-decoration-none text-secondary d-inline-flex align-items-center gap-1 hover-purple fw-medium">
            <i class="bi bi-arrow-left"></i> Kembali ke Bukti Pendaftaran
        </a>
        <div class="text-muted d-none d-sm-block">
            <span class="badge bg-purple-subtle text-purple border px-2.5 py-1" style="background: #F3E8FF; border-color: #E9D8FD !important; color: #6B2D8C;">
                <i class="bi bi-mortarboard-fill me-1"></i> PORTAL SISWA (PORSIS)
            </span>
        </div>
    </div>

    <!-- Alert Header Integrasi -->
    <div class="card border-0 rounded-4 p-3 p-md-4 mb-3 shadow-sm porsis-header-card" style="background: linear-gradient(135deg, #FAF5FF 0%, #F5EEFA 100%); border: 1.5px solid #E9D8FD !important; border-left: 5px solid #8B5CF6 !important;">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2.5">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1.5 flex-wrap">
                    <span class="badge bg-success text-white px-2.5 py-0.5 rounded-pill fw-bold" style="font-size: 0.72rem;">DITERIMA RESMI</span>
                    <span class="text-muted small">• No. Registrasi: <strong class="text-dark">{{ $registration->registration_number }}</strong></span>
                </div>
                <h4 class="fw-bold text-dark mb-1 fs-5 fs-md-4" style="letter-spacing: -0.01em;">Lengkapi Biodata Portal Siswa (PORSIS)</h4>
                <p class="text-secondary small mb-0 lh-sm">
                    Selamat bergabung ananda <strong>{{ $registration->full_name }}</strong>. Mohon Orang Tua Murid melengkapi data buku induk sekolah di bawah ini.
                </p>
            </div>
            <div class="d-flex align-items-center justify-content-between w-100-mobile gap-2 pt-1 pt-md-0 border-top-mobile">
                <span class="small text-muted d-md-none">Status:</span>
                <span class="badge {{ $student->data_completion_status === 'Lengkap' ? 'bg-success' : 'bg-warning text-dark' }} px-3 py-1.5 rounded-pill fw-bold" id="mainStatusBadge">
                    <i class="bi {{ $student->data_completion_status === 'Lengkap' ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill' }} me-1"></i>
                    {{ $student->data_completion_status }} (<span id="mainPercentText">{{ $student->completion_percentage }}%</span>)
                </span>
            </div>
        </div>
    </div>

    <!-- STICKY PROGRESS & PENANDA FORM (REAL-TIME LIVE INDICATOR - ULTRA CLEAN & COMPACT) -->
    <div class="card border-0 rounded-4 shadow-sm p-2.5 p-md-3 mb-4 sticky-top porsis-sticky-tracker">
        <!-- Baris 1: Status & Persentase Ringkas -->
        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
            <div class="d-flex align-items-center gap-1.5 gap-sm-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0 shadow-2xs" style="width: 26px; height: 26px; background: linear-gradient(135deg, #6B2D8C, #9333EA); font-size: 0.8rem;">
                    <i class="bi bi-ui-checks-grid"></i>
                </div>
                <strong class="text-dark small text-nowrap fw-bold" style="font-size: 0.82rem;">Penanda Form</strong>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill border px-2.5 py-1 text-nowrap d-inline-flex align-items-center gap-1.5 shadow-2xs" style="background: #FAF5FF; border-color: #E9D8FD !important; font-size: 0.72rem;" id="statSummaryText">
                    <span class="fw-bold" style="color: #6B2D8C;"><span id="statFilledCount">0</span> Terisi</span>
                    <span class="text-muted" style="opacity: 0.6;">•</span>
                    <span id="statReqStatus" class="fw-semibold text-warning-emphasis">Memuat...</span>
                </span>
                <!-- Petunjuk Warna (Desktop only agar mobile tetap ramping) -->
                <div class="text-muted d-none d-lg-block" style="font-size: 0.73rem;">
                    <span class="text-success fw-semibold"><i class="bi bi-check-circle-fill"></i> Terisi</span>
                    <span class="mx-1">•</span>
                    <span class="text-warning-emphasis fw-semibold"><i class="bi bi-exclamation-circle-fill text-warning"></i> Belum Diisi</span>
                </div>
            </div>
        </div>

        <!-- Baris 2: Jump Navigation (Interactive Smooth Auto-Scroll Tabs) -->
        <div class="porsis-jump-row mb-2 py-0.5">
            <a href="#section-1" class="jump-nav-btn active" data-target="#section-1">
                <span>1. Siswa</span><span class="badge rounded-pill bg-secondary ms-1" id="jumpSec1">0/0</span>
            </a>
            <a href="#section-2" class="jump-nav-btn" data-target="#section-2">
                <span>2. Ayah</span><span class="badge rounded-pill bg-secondary ms-1" id="jumpSec2">0/0</span>
            </a>
            <a href="#section-3" class="jump-nav-btn" data-target="#section-3">
                <span>3. Ibu</span><span class="badge rounded-pill bg-secondary ms-1" id="jumpSec3">0/0</span>
            </a>
            <a href="#section-4" class="jump-nav-btn" data-target="#section-4">
                <span>4. Wali</span><span class="badge rounded-pill bg-secondary ms-1" id="jumpSec4">Opsional</span>
            </a>
        </div>

        <!-- Baris 3: Slim Progress bar real-time -->
        <div class="progress" style="height: 6px; border-radius: 9999px; background-color: #F1F5F9;">
            <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" id="progressBarFill" style="width: {{ $student->completion_percentage }}%;" aria-valuenow="{{ $student->completion_percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-4 shadow-sm p-3 mb-4">
            <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon periksa kembali input berikut:</div>
            <ul class="mb-0 small ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('porsis.submit', $registration->registration_number) }}" enctype="multipart/form-data" id="porsisForm">
        @csrf

        <!-- SECTION 1: DATA PRIBADI CALON MURID -->
        <div class="card border-0 rounded-4 shadow-sm p-3 p-md-4 mb-4 bg-white" id="section-1" style="border: 1px solid #ECE7F5 !important;">
            <div class="d-flex align-items-center justify-content-between pb-2.5 mb-3 border-bottom flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width:34px; height:34px; background:#6B2D8C; font-size:1rem;">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-0 fs-6 fs-md-5">1. Biodata Pribadi Calon Murid</h5>
                        <small class="text-muted d-none d-sm-block">Data identitas kependudukan dan fisik anak</small>
                    </div>
                </div>
                <div>
                    <span class="badge rounded-pill px-2.5 py-1 fw-bold" id="sec-badge-1" style="font-size: 0.72rem;">
                        Memuat...
                    </span>
                </div>
            </div>

            <div class="row g-3">
                <!-- Foto Profil Siswa -->
                <div class="col-12 col-md-4 mb-2">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Pas Foto Siswa <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="photo"></span>
                    </label>
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 border d-flex align-items-center justify-content-center overflow-hidden bg-light flex-shrink-0" style="width: 80px; height: 100px; border-color: #E2E8F0 !important;">
                            @if($student->photo)
                                <img src="{{ asset('storage/' . $student->photo) }}" alt="Foto Siswa" class="w-100 h-100 object-fit-cover" id="previewPhoto">
                            @else
                                <i class="bi bi-person text-muted" id="placeholderPhoto" style="font-size: 2.5rem;"></i>
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <input type="file" name="photo" id="photo" class="form-control form-control-sm track-field" data-section="1" data-required="true" data-has-existing="{{ $student->photo ? 'true' : 'false' }}" accept="image/jpeg,image/png,image/webp" {{ $student->photo ? '' : 'required' }}>
                            <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">Format JPG/PNG/WebP, maks. 3MB.</small>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-8">
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                                <span>Nama Lengkap Murid</span>
                                <span class="porsis-indicator-tag porsis-tag-filled"><i class="bi bi-check-circle-fill"></i> Terisi (PORMIN)</span>
                            </label>
                            <input type="text" class="form-control bg-light porsis-input-filled" value="{{ $registration->full_name }}" disabled readonly>
                            <small class="text-muted" style="font-size: 0.72rem;">Sesuai data pendaftaran PORMIN.</small>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                                <span>Nama Panggilan</span>
                                <span class="porsis-indicator-tag" data-for="nickname"></span>
                            </label>
                            <input type="text" name="nickname" id="nickname" class="form-control track-field" data-section="1" data-required="false" value="{{ old('nickname', $student->nickname) }}" placeholder="Contoh: Mizan">
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                                <span>NIK Murid (16 Digit) <span class="text-danger">*</span></span>
                                <span class="porsis-indicator-tag" data-for="nik"></span>
                            </label>
                            <input type="text" name="nik" id="nik" class="form-control track-field" data-section="1" data-required="true" maxlength="25" value="{{ old('nik', $student->nik) }}" placeholder="Nomor Induk Kependudukan">
                            <small class="text-muted" style="font-size: 0.72rem;">Tercantum pada Kartu Keluarga (KK).</small>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                                <span>Nomor Kartu Keluarga (KK) <span class="text-danger">*</span></span>
                                <span class="porsis-indicator-tag" data-for="kk_number"></span>
                            </label>
                            <input type="text" name="kk_number" id="kk_number" class="form-control track-field" data-section="1" data-required="true" maxlength="25" value="{{ old('kk_number', $student->kk_number) }}" placeholder="Nomor KK 16 Digit">
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nomor Akta Kelahiran <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="birth_cert_no"></span>
                    </label>
                    <input type="text" name="birth_cert_no" id="birth_cert_no" class="form-control track-field" data-section="1" data-required="true" value="{{ old('birth_cert_no', $student->birth_cert_no) }}" placeholder="Contoh: 1671-LU-12062016-0002">
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>NISN (Jika Ada)</span>
                        <span class="porsis-indicator-tag" data-for="nisn"></span>
                    </label>
                    <input type="text" name="nisn" id="nisn" class="form-control track-field" data-section="1" data-required="false" value="{{ old('nisn', $student->nisn) }}" placeholder="Nomor Induk Siswa Nasional">
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Kewarganegaraan <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="citizenship"></span>
                    </label>
                    <x-dropdown-menu 
                        name="citizenship" 
                        id="citizenship" 
                        :value="$student->citizenship ?: 'WNI'" 
                        :section="1" 
                        :required="true" 
                        :options="[
                            ['value' => 'WNI', 'label' => 'WNI (Warga Negara Indonesia)', 'icon' => 'bi bi-flag-fill text-danger'],
                            ['value' => 'WNA', 'label' => 'WNA (Warga Negara Asing)', 'icon' => 'bi bi-globe text-primary'],
                        ]" 
                    />
                </div>

                <div class="col-12 col-sm-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Agama <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="religion"></span>
                    </label>
                    <x-dropdown-menu 
                        name="religion" 
                        id="religion" 
                        :value="$student->religion ?: 'Islam'" 
                        :section="1" 
                        :required="true" 
                        :options="[
                            ['value' => 'Islam', 'label' => 'Islam', 'icon' => 'bi bi-moon-stars-fill text-success'],
                            ['value' => 'Kristen', 'label' => 'Kristen', 'icon' => 'bi bi-star-fill text-warning'],
                            ['value' => 'Katolik', 'label' => 'Katolik', 'icon' => 'bi bi-star text-warning'],
                            ['value' => 'Hindu', 'label' => 'Hindu', 'icon' => 'bi bi-flower1 text-info'],
                            ['value' => 'Buddha', 'label' => 'Buddha', 'icon' => 'bi bi-sun-fill text-warning'],
                        ]" 
                    />
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Anak Ke- <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="child_order"></span>
                    </label>
                    <input type="number" name="child_order" id="child_order" min="1" class="form-control track-field" data-section="1" data-required="true" required value="{{ old('child_order', $student->child_order ?: 1) }}">
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Jumlah Saudara Kandung</span>
                        <span class="porsis-indicator-tag" data-for="siblings_count"></span>
                    </label>
                    <input type="number" name="siblings_count" id="siblings_count" min="0" class="form-control track-field" data-section="1" data-required="false" value="{{ old('siblings_count', $student->siblings_count ?: 0) }}">
                </div>

                <div class="col-12 col-sm-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nama Kakek Kandung</span>
                        <span class="porsis-indicator-tag" data-for="grandfather_name"></span>
                    </label>
                    <input type="text" name="grandfather_name" id="grandfather_name" class="form-control track-field" data-section="1" data-required="false" value="{{ old('grandfather_name', $student->grandfather_name) }}" placeholder="Nama kakek dari pihak ayah">
                </div>
                <div class="col-12 col-sm-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Cita-Cita Murid</span>
                        <span class="porsis-indicator-tag" data-for="aspiration"></span>
                    </label>
                    <input type="text" name="aspiration" id="aspiration" class="form-control track-field" data-section="1" data-required="false" value="{{ old('aspiration', $student->aspiration) }}" placeholder="Contoh: Dokter, Pilot, Polisi, Hafidz Quran">
                </div>

                <div class="col-12 col-sm-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Email Aktif (OTM / Murid)</span>
                        <span class="porsis-indicator-tag" data-for="email"></span>
                    </label>
                    <input type="email" name="email" id="email" class="form-control track-field" data-section="1" data-required="false" value="{{ old('email', $student->email) }}" placeholder="contoh@gmail.com">
                </div>
                <div class="col-12 col-sm-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>No. WhatsApp / Telepon <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="phone"></span>
                    </label>
                    <input type="text" name="phone" id="phone" class="form-control track-field" data-section="1" data-required="true" required value="{{ old('phone', $student->phone) }}" placeholder="08xxxxxxxxxx">
                </div>

                <!-- Alamat Domisili Lengkap -->
                <div class="col-12">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Alamat Tempat Tinggal Lengkap <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="address"></span>
                    </label>
                    <textarea name="address" id="address" class="form-control track-field" data-section="1" data-required="true" rows="2" required placeholder="Jalan, No. Rumah, Blok, Komplek">{{ old('address', $student->address) }}</textarea>
                </div>
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>RT / RW</span>
                        <span class="porsis-indicator-tag" data-for="rt_rw"></span>
                    </label>
                    <input type="text" name="rt_rw" id="rt_rw" class="form-control track-field" data-section="1" data-required="false" value="{{ old('rt_rw', $student->rt_rw) }}" placeholder="Contoh: 32 / 09">
                </div>
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Kelurahan / Desa</span>
                        <span class="porsis-indicator-tag" data-for="kelurahan"></span>
                    </label>
                    <input type="text" name="kelurahan" id="kelurahan" class="form-control track-field" data-section="1" data-required="false" value="{{ old('kelurahan', $student->kelurahan) }}" placeholder="Kelurahan">
                </div>
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Kecamatan</span>
                        <span class="porsis-indicator-tag" data-for="kecamatan"></span>
                    </label>
                    <input type="text" name="kecamatan" id="kecamatan" class="form-control track-field" data-section="1" data-required="false" value="{{ old('kecamatan', $student->kecamatan) }}" placeholder="Kecamatan">
                </div>
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Kode Pos</span>
                        <span class="porsis-indicator-tag" data-for="postal_code"></span>
                    </label>
                    <input type="text" name="postal_code" id="postal_code" class="form-control track-field" data-section="1" data-required="false" value="{{ old('postal_code', $student->postal_code) }}" placeholder="30126">
                </div>

                <!-- Kondisi Fisik & Jarak Tempuh (3 Kolom Simetris) -->
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Berat Badan (kg)</span>
                        <span class="porsis-indicator-tag" data-for="weight"></span>
                    </label>
                    <input type="number" name="weight" id="weight" min="5" max="200" class="form-control track-field" data-section="1" data-required="false" value="{{ old('weight', $student->weight) }}" placeholder="Contoh: 20">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Tinggi Badan (cm)</span>
                        <span class="porsis-indicator-tag" data-for="height"></span>
                    </label>
                    <input type="number" name="height" id="height" min="40" max="250" class="form-control track-field" data-section="1" data-required="false" value="{{ old('height', $student->height) }}" placeholder="Contoh: 115">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Jarak ke Sekolah (km)</span>
                        <span class="porsis-indicator-tag" data-for="distance_to_school"></span>
                    </label>
                    <input type="number" name="distance_to_school" id="distance_to_school" min="0" max="150" class="form-control track-field" data-section="1" data-required="false" value="{{ old('distance_to_school', $student->distance_to_school) }}" placeholder="Contoh: 4">
                </div>

                <!-- Moda Transportasi & Tempat Tinggal (2 Kolom Lebar Seimbang) -->
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Moda Transportasi</span>
                        <span class="porsis-indicator-tag" data-for="transport_mode"></span>
                    </label>
                    <x-dropdown-menu 
                        name="transport_mode" 
                        id="transport_mode" 
                        :value="$student->transport_mode" 
                        placeholder="-- Pilih Moda --"
                        :section="1" 
                        :required="false" 
                        :options="[
                            ['value' => 'Pribadi', 'label' => 'Pribadi', 'icon' => 'bi bi-car-front-fill text-info'],
                            ['value' => 'Jemputan Sekolah', 'label' => 'Jemputan Sekolah', 'icon' => 'bi bi-bus-front-fill text-warning'],
                            ['value' => 'Kendaraan Umum', 'label' => 'Kendaraan Umum', 'icon' => 'bi bi-train-front text-secondary'],
                            ['value' => 'Jalan Kaki', 'label' => 'Jalan Kaki', 'icon' => 'bi bi-person-walking text-success'],
                            ['value' => 'Sepeda Motor', 'label' => 'Sepeda Motor', 'icon' => 'bi bi-bicycle text-primary'],
                            ['value' => 'Mobil Pribadi', 'label' => 'Mobil Pribadi', 'icon' => 'bi bi-car-front text-info'],
                            ['value' => 'Lainnya', 'label' => 'Lainnya', 'icon' => 'bi bi-geo-alt-fill text-danger'],
                        ]" 
                    />
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Tempat Tinggal Anak</span>
                        <span class="porsis-indicator-tag" data-for="residence_type"></span>
                    </label>
                    <x-dropdown-menu 
                        name="residence_type" 
                        id="residence_type" 
                        :value="$student->residence_type ?: 'Bersama Orang Tua'" 
                        :section="1" 
                        :required="false" 
                        :options="[
                            ['value' => 'Bersama Orang Tua', 'label' => 'Bersama Orang Tua', 'icon' => 'bi bi-house-door-fill text-success'],
                            ['value' => 'Bersama Wali', 'label' => 'Bersama Wali', 'icon' => 'bi bi-people-fill text-primary'],
                            ['value' => 'Asrama / Pesantren', 'label' => 'Asrama / Pesantren', 'icon' => 'bi bi-building text-warning'],
                            ['value' => 'Kost', 'label' => 'Kost', 'icon' => 'bi bi-door-open-fill text-info'],
                            ['value' => 'Lainnya', 'label' => 'Lainnya', 'icon' => 'bi bi-pin-map-fill text-secondary'],
                        ]" 
                    />
                </div>

                <!-- Riwayat Sekolah Sebelumnya & Ijazah (2 Kolom Lebar Seimbang) -->
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Asal Sekolah Sebelumnya</span>
                        <span class="porsis-indicator-tag" data-for="previous_school"></span>
                    </label>
                    <input type="text" name="previous_school" id="previous_school" class="form-control track-field" data-section="1" data-required="false" value="{{ old('previous_school', $student->previous_school) }}" placeholder="Nama TK/PAUD sebelumnya">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nomor Ijazah (Jika Ada)</span>
                        <span class="porsis-indicator-tag" data-for="ijazah_no"></span>
                    </label>
                    <input type="text" name="ijazah_no" id="ijazah_no" class="form-control track-field" data-section="1" data-required="false" value="{{ old('ijazah_no', $student->ijazah_no) }}" placeholder="Nomor Seri Ijazah">
                </div>
            </div>
        </div>

        <!-- SECTION 2: BIODATA AYAH KANDUNG -->
        <div class="card border-0 rounded-4 shadow-sm p-3 p-md-4 mb-4 bg-white" id="section-2" style="border: 1px solid #ECE7F5 !important;">
            <div class="d-flex align-items-center justify-content-between pb-2.5 mb-3 border-bottom flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width:34px; height:34px; background:#0284C7; font-size:1rem;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-0 fs-6 fs-md-5">2. Biodata Ayah Kandung</h5>
                        <small class="text-muted d-none d-sm-block">Data identitas, pekerjaan, dan kontak ayah</small>
                    </div>
                </div>
                <div>
                    <span class="badge rounded-pill px-2.5 py-1 fw-bold" id="sec-badge-2" style="font-size: 0.72rem;">
                        Memuat...
                    </span>
                </div>
            </div>

            <div class="row g-3">
                <!-- Baris 1: Identitas Pokok Ayah (3 Kolom Simetris) -->
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>NIK Ayah (16 Digit) <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="father_nik"></span>
                    </label>
                    <input type="text" name="father_nik" id="father_nik" class="form-control track-field" data-section="2" data-required="true" required maxlength="25" value="{{ old('father_nik', $student->father_nik) }}" placeholder="NIK Ayah sesuai KTP/KK">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nama Lengkap Ayah <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="father_name"></span>
                    </label>
                    <input type="text" name="father_name" id="father_name" class="form-control track-field" data-section="2" data-required="true" required value="{{ old('father_name', $student->father_name) }}" placeholder="Nama lengkap & gelar">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Tanggal Lahir Ayah <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="father_birth_date"></span>
                    </label>
                    <input type="date" name="father_birth_date" id="father_birth_date" class="form-control track-field" data-section="2" data-required="true" required value="{{ old('father_birth_date', $student->father_birth_date?->format('Y-m-d')) }}">
                </div>

                <!-- Baris 2: Kontak & Pendidikan Ayah (2 Kolom Lebar Seimbang) -->
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nomor HP / WA Ayah <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="father_phone"></span>
                    </label>
                    <input type="text" name="father_phone" id="father_phone" class="form-control track-field" data-section="2" data-required="true" required value="{{ old('father_phone', $student->father_phone) }}" placeholder="08xxxxxxxxxx">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Pendidikan Terakhir Ayah <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="father_education"></span>
                    </label>
                    <x-dropdown-menu 
                        name="father_education" 
                        id="father_education" 
                        :value="$student->father_education" 
                        placeholder="-- Pilih Pendidikan --"
                        :section="2" 
                        :required="true" 
                        :options="[
                            ['value' => 'SD / Sederajat', 'label' => 'SD / Sederajat', 'icon' => 'bi bi-book text-muted'],
                            ['value' => 'SMP / Sederajat', 'label' => 'SMP / Sederajat', 'icon' => 'bi bi-book-half text-info'],
                            ['value' => 'SMA / SMK', 'label' => 'SMA / SMK', 'icon' => 'bi bi-backpack text-primary'],
                            ['value' => 'D1 / D2 / D3', 'label' => 'D1 / D2 / D3', 'icon' => 'bi bi-mortarboard text-warning'],
                            ['value' => 'D4 / S1', 'label' => 'D4 / S1', 'icon' => 'bi bi-mortarboard-fill text-success'],
                            ['value' => 'S2', 'label' => 'S2 (Magister)', 'icon' => 'bi bi-award-fill text-warning'],
                            ['value' => 'S3', 'label' => 'S3 (Doktor)', 'icon' => 'bi bi-award text-danger'],
                            ['value' => 'Lainnya', 'label' => 'Lainnya', 'icon' => 'bi bi-three-dots text-secondary'],
                        ]" 
                    />
                </div>

                <!-- Baris 3: Karir & Finansial Ayah (2 Kolom Lebar Seimbang) -->
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Pekerjaan Ayah <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="father_job"></span>
                    </label>
                    <input type="text" name="father_job" id="father_job" class="form-control track-field" data-section="2" data-required="true" required value="{{ old('father_job', $student->father_job) }}" placeholder="Contoh: PNS, BUMN, Wiraswasta">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Penghasilan Bulanan Ayah <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="father_income"></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0">Rp</span>
                        <input type="text" name="father_income" id="father_income" class="form-control border-start-0 track-field currency-input" data-section="2" data-required="true" required value="{{ old('father_income', $student->father_income) }}" placeholder="10.000.000">
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 3: BIODATA IBU KANDUNG -->
        <div class="card border-0 rounded-4 shadow-sm p-3 p-md-4 mb-4 bg-white" id="section-3" style="border: 1px solid #ECE7F5 !important;">
            <div class="d-flex align-items-center justify-content-between pb-2.5 mb-3 border-bottom flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width:34px; height:34px; background:#EC4899; font-size:1rem;">
                        <i class="bi bi-heart-fill"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-0 fs-6 fs-md-5">3. Biodata Ibu Kandung</h5>
                        <small class="text-muted d-none d-sm-block">Data identitas, pekerjaan, dan kontak ibu</small>
                    </div>
                </div>
                <div>
                    <span class="badge rounded-pill px-2.5 py-1 fw-bold" id="sec-badge-3" style="font-size: 0.72rem;">
                        Memuat...
                    </span>
                </div>
            </div>

            <div class="row g-3">
                <!-- Baris 1: Identitas Pokok Ibu (3 Kolom Simetris) -->
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>NIK Ibu (16 Digit) <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="mother_nik"></span>
                    </label>
                    <input type="text" name="mother_nik" id="mother_nik" class="form-control track-field" data-section="3" data-required="true" required maxlength="25" value="{{ old('mother_nik', $student->mother_nik) }}" placeholder="NIK Ibu sesuai KTP/KK">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nama Lengkap Ibu <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="mother_name"></span>
                    </label>
                    <input type="text" name="mother_name" id="mother_name" class="form-control track-field" data-section="3" data-required="true" required value="{{ old('mother_name', $student->mother_name) }}" placeholder="Nama lengkap & gelar">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Tanggal Lahir Ibu <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="mother_birth_date"></span>
                    </label>
                    <input type="date" name="mother_birth_date" id="mother_birth_date" class="form-control track-field" data-section="3" data-required="true" required value="{{ old('mother_birth_date', $student->mother_birth_date?->format('Y-m-d')) }}">
                </div>

                <!-- Baris 2: Kontak & Pendidikan Ibu (2 Kolom Lebar Seimbang) -->
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nomor HP / WA Ibu <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="mother_phone"></span>
                    </label>
                    <input type="text" name="mother_phone" id="mother_phone" class="form-control track-field" data-section="3" data-required="true" required value="{{ old('mother_phone', $student->mother_phone) }}" placeholder="08xxxxxxxxxx">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Pendidikan Terakhir Ibu <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="mother_education"></span>
                    </label>
                    <x-dropdown-menu 
                        name="mother_education" 
                        id="mother_education" 
                        :value="$student->mother_education" 
                        placeholder="-- Pilih Pendidikan --"
                        :section="3" 
                        :required="true" 
                        :options="[
                            ['value' => 'SD / Sederajat', 'label' => 'SD / Sederajat', 'icon' => 'bi bi-book text-muted'],
                            ['value' => 'SMP / Sederajat', 'label' => 'SMP / Sederajat', 'icon' => 'bi bi-book-half text-info'],
                            ['value' => 'SMA / SMK', 'label' => 'SMA / SMK', 'icon' => 'bi bi-backpack text-primary'],
                            ['value' => 'D1 / D2 / D3', 'label' => 'D1 / D2 / D3', 'icon' => 'bi bi-mortarboard text-warning'],
                            ['value' => 'D4 / S1', 'label' => 'D4 / S1', 'icon' => 'bi bi-mortarboard-fill text-success'],
                            ['value' => 'S2', 'label' => 'S2 (Magister)', 'icon' => 'bi bi-award-fill text-warning'],
                            ['value' => 'S3', 'label' => 'S3 (Doktor)', 'icon' => 'bi bi-award text-danger'],
                            ['value' => 'Lainnya', 'label' => 'Lainnya', 'icon' => 'bi bi-three-dots text-secondary'],
                        ]" 
                    />
                </div>

                <!-- Baris 3: Karir & Finansial Ibu (2 Kolom Lebar Seimbang) -->
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Pekerjaan Ibu <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="mother_job"></span>
                    </label>
                    <input type="text" name="mother_job" id="mother_job" class="form-control track-field" data-section="3" data-required="true" required value="{{ old('mother_job', $student->mother_job) }}" placeholder="Contoh: Ibu Rumah Tangga, PNS, Dokter">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Penghasilan Bulanan Ibu <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="mother_income"></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0">Rp</span>
                        <input type="text" name="mother_income" id="mother_income" class="form-control border-start-0 track-field currency-input" data-section="3" data-required="true" required value="{{ old('mother_income', $student->mother_income) }}" placeholder="5.000.000">
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 4: BIODATA WALI MURID (OPSIONAL) -->
        <div class="card border-0 rounded-4 shadow-sm p-3 p-md-4 mb-4 bg-white" id="section-4" style="border: 1px solid #ECE7F5 !important;">
            <div class="d-flex align-items-center justify-content-between pb-2.5 mb-3 border-bottom flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width:34px; height:34px; background:#64748B; font-size:1rem;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-0 fs-6 fs-md-5">4. Biodata Wali Murid (Opsional)</h5>
                        <small class="text-muted d-none d-sm-block">Hanya diisi jika calon murid tinggal bersama wali</small>
                    </div>
                </div>
                <div>
                    <span class="badge rounded-pill px-2.5 py-1 fw-medium bg-light text-muted border" id="sec-badge-4" style="font-size: 0.72rem;">
                        Opsional
                    </span>
                </div>
            </div>

            <div class="row g-3">
                <!-- Baris 1: Identitas Pokok Wali (3 Kolom Simetris) -->
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Hubungan Wali dengan Murid</span>
                        <span class="porsis-indicator-tag" data-for="guardian_relation"></span>
                    </label>
                    <input type="text" name="guardian_relation" id="guardian_relation" class="form-control track-field" data-section="4" data-required="false" value="{{ old('guardian_relation', $student->guardian_relation) }}" placeholder="Contoh: Kakek, Nenek, Paman, Tante">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>NIK Wali (Jika Ada)</span>
                        <span class="porsis-indicator-tag" data-for="guardian_nik"></span>
                    </label>
                    <input type="text" name="guardian_nik" id="guardian_nik" class="form-control track-field" data-section="4" data-required="false" maxlength="25" value="{{ old('guardian_nik', $student->guardian_nik) }}" placeholder="NIK Wali sesuai KTP">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nama Lengkap Wali</span>
                        <span class="porsis-indicator-tag" data-for="guardian_name"></span>
                    </label>
                    <input type="text" name="guardian_name" id="guardian_name" class="form-control track-field" data-section="4" data-required="false" value="{{ old('guardian_name', $student->guardian_name) }}" placeholder="Nama lengkap wali">
                </div>

                <!-- Baris 2: Kontak & Usia Wali (2 Kolom Lebar Seimbang) -->
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Tanggal Lahir Wali</span>
                        <span class="porsis-indicator-tag" data-for="guardian_birth_date"></span>
                    </label>
                    <input type="date" name="guardian_birth_date" id="guardian_birth_date" class="form-control track-field" data-section="4" data-required="false" value="{{ old('guardian_birth_date', $student->guardian_birth_date?->format('Y-m-d')) }}">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nomor HP / WA Wali</span>
                        <span class="porsis-indicator-tag" data-for="guardian_phone"></span>
                    </label>
                    <input type="text" name="guardian_phone" id="guardian_phone" class="form-control track-field" data-section="4" data-required="false" value="{{ old('guardian_phone', $student->guardian_phone) }}" placeholder="08xxxxxxxxxx">
                </div>

                <!-- Baris 3: Pendidikan, Pekerjaan & Finansial Wali (3 Kolom Simetris) -->
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Pendidikan Wali</span>
                        <span class="porsis-indicator-tag" data-for="guardian_education"></span>
                    </label>
                    <x-dropdown-menu 
                        name="guardian_education" 
                        id="guardian_education" 
                        :value="$student->guardian_education" 
                        placeholder="-- Pilih Pendidikan --"
                        :section="4" 
                        :required="false" 
                        :options="[
                            ['value' => 'SD / Sederajat', 'label' => 'SD / Sederajat', 'icon' => 'bi bi-book text-muted'],
                            ['value' => 'SMP / Sederajat', 'label' => 'SMP / Sederajat', 'icon' => 'bi bi-book-half text-info'],
                            ['value' => 'SMA / SMK', 'label' => 'SMA / SMK', 'icon' => 'bi bi-backpack text-primary'],
                            ['value' => 'D1 / D2 / D3', 'label' => 'D1 / D2 / D3', 'icon' => 'bi bi-mortarboard text-warning'],
                            ['value' => 'D4 / S1', 'label' => 'D4 / S1', 'icon' => 'bi bi-mortarboard-fill text-success'],
                            ['value' => 'S2', 'label' => 'S2 (Magister)', 'icon' => 'bi bi-award-fill text-warning'],
                            ['value' => 'S3', 'label' => 'S3 (Doktor)', 'icon' => 'bi bi-award text-danger'],
                            ['value' => 'Lainnya', 'label' => 'Lainnya', 'icon' => 'bi bi-three-dots text-secondary'],
                        ]" 
                    />
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Pekerjaan Wali</span>
                        <span class="porsis-indicator-tag" data-for="guardian_job"></span>
                    </label>
                    <input type="text" name="guardian_job" id="guardian_job" class="form-control track-field" data-section="4" data-required="false" value="{{ old('guardian_job', $student->guardian_job) }}" placeholder="Pekerjaan wali">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Penghasilan Wali</span>
                        <span class="porsis-indicator-tag" data-for="guardian_income"></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0">Rp</span>
                        <input type="text" name="guardian_income" id="guardian_income" class="form-control border-start-0 track-field currency-input" data-section="4" data-required="false" value="{{ old('guardian_income', $student->guardian_income) }}" placeholder="5.000.000">
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi Simpan -->
        <div class="card border-0 rounded-4 shadow-sm p-3 p-md-4 bg-white text-center">
            <p class="text-muted small mb-3">
                <i class="bi bi-shield-check text-success me-1"></i>
                Dengan menekan tombol simpan, Anda menyatakan bahwa data yang diisikan adalah benar dan valid untuk arsip buku induk sekolah.
            </p>
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                <a href="{{ route('registration.result', $registration->registration_number) }}" class="btn btn-light rounded-pill px-4 py-2.5 fw-semibold border">
                    Batal
                </a>
                <button type="submit" class="btn btn-azhar rounded-pill px-5 py-2.5 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-2" id="btnSubmitPorsis">
                    <i class="bi bi-save-fill"></i>
                    <span>Simpan & Lengkapi Data PORSIS</span>
                </button>
            </div>
        </div>
    </form>
</div>

@push('head')
<style>
    /* Form Label & Layout Konsisten Desktop */
    .form-label {
        font-size: 0.8125rem !important;
        font-weight: 700 !important;
        margin-bottom: 0.35rem !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 0.5rem !important;
        min-height: 24px !important;
        line-height: 1.3 !important;
    }
    .form-label > span:first-child {
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.2rem !important;
        flex: 1 1 auto !important;
    }

    /* Tag Indikator Kolom */
    .porsis-indicator-tag {
        font-size: 0.68rem;
        font-weight: 600;
        padding: 0.12rem 0.5rem;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        letter-spacing: 0.01em;
        transition: all 0.2s ease;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
    }
    .porsis-tag-filled {
        background-color: #ECFDF5;
        color: #047857;
        border: 1px solid #A7F3D0;
    }
    .porsis-tag-empty {
        background-color: #FFFBEB;
        color: #B45309;
        border: 1px solid #FDE68A;
    }
    .porsis-tag-optional {
        background-color: #F8FAFC;
        color: #64748B;
        border: 1px solid #E2E8F0;
    }

    /* Standarisasi Tinggi Input & Radius */
    .form-control, .form-select {
        min-height: 42px;
        border-radius: 0.65rem;
        font-size: 0.875rem;
    }
    .input-group .form-control {
        min-height: 42px;
        border-top-right-radius: 0.65rem !important;
        border-bottom-right-radius: 0.65rem !important;
    }
    .input-group-text {
        min-height: 42px;
        border-top-left-radius: 0.65rem !important;
        border-bottom-left-radius: 0.65rem !important;
        background: #F8FAFC !important;
        font-weight: 600;
        color: #64748B;
        border-color: #E2E8F0;
    }

    /* Highlight Input Berdasarkan Status */
    .porsis-input-filled {
        border-color: #86EFAC !important;
        background-color: #F0FDF4 !important;
    }
    .porsis-input-filled:focus {
        border-color: #10B981 !important;
        box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.15) !important;
        background-color: #FFFFFF !important;
    }

    .porsis-input-empty {
        border-color: #FCD34D !important;
        background-color: #FFFDF5 !important;
    }
    .porsis-input-empty:focus {
        border-color: #F59E0B !important;
        box-shadow: 0 0 0 0.25rem rgba(245, 158, 11, 0.15) !important;
        background-color: #FFFFFF !important;
    }

    .jump-nav-btn {
        transition: all 0.2s ease;
    }
    .jump-nav-btn:hover {
        background-color: #FAF5FF !important;
        border-color: #C084FC !important;
        color: #6B2D8C !important;
    }

    /* ========================================================
       PORMIN THEME CUSTOM DROPDOWN (Al-Azhar Purple Aesthetic)
       ======================================================== */
    .porsis-dropdown-trigger {
        background: #FFFFFF !important;
        background: linear-gradient(180deg, #FFFFFF 0%, #FAF8FC 100%) !important;
        color: #1F1626 !important;
        border: 1.5px solid #E9D8FD !important;
        border-radius: 0.65rem !important;
        box-shadow: 0 2px 6px rgba(107, 45, 140, 0.04) !important;
        backdrop-filter: blur(10px) !important;
        -webkit-backdrop-filter: blur(10px) !important;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        cursor: pointer;
        min-height: 42px !important;
    }
    .porsis-dropdown-trigger:hover {
        background: #FBF7FF !important;
        border-color: #C084FC !important;
        box-shadow: 0 4px 16px rgba(107, 45, 140, 0.12) !important;
    }
    .porsis-dropdown-trigger:focus, 
    .porsis-dropdown-container.is-open .porsis-dropdown-trigger {
        background: #FFFFFF !important;
        border-color: #6B2D8C !important;
        box-shadow: 0 0 0 0.22rem rgba(107, 45, 140, 0.18) !important;
        outline: none !important;
    }

    .porsis-dropdown-text.porsis-text-selected {
        color: #3A154F !important;
        font-weight: 600 !important;
    }
    .porsis-dropdown-text.porsis-text-placeholder {
        color: #94A3B8 !important;
        font-weight: 400 !important;
    }
    .porsis-dropdown-icon {
        color: #6B2D8C !important;
    }

    .porsis-chevron {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        color: #6B2D8C !important;
    }
    .porsis-dropdown-container.is-open .porsis-chevron {
        transform: rotate(180deg);
    }

    /* Menu Popup */
    .porsis-dropdown-menu {
        display: none;
        z-index: 1050;
        background: #FFFFFF !important;
        background: rgba(255, 255, 255, 0.98) !important;
        border-radius: 0.85rem !important;
        box-shadow: 0 16px 38px rgba(58, 21, 79, 0.16), 0 4px 14px rgba(107, 45, 140, 0.08) !important;
        backdrop-filter: blur(14px) !important;
        -webkit-backdrop-filter: blur(14px) !important;
        border: 1.5px solid #E9D8FD !important;
        max-height: 250px;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #C084FC #FAF5FF;
    }
    .porsis-dropdown-menu::-webkit-scrollbar {
        width: 6px;
    }
    .porsis-dropdown-menu::-webkit-scrollbar-thumb {
        background-color: #C084FC;
        border-radius: 9999px;
    }
    .porsis-dropdown-menu::-webkit-scrollbar-track {
        background-color: #FAF5FF;
    }

    .porsis-dropdown-container.is-open .porsis-dropdown-menu {
        display: flex;
        animation: porsisDropdownSpring 0.38s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    @keyframes porsisDropdownSpring {
        0% {
            opacity: 0;
            transform: translateY(-8px) scale(0.96);
            filter: blur(6px);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
            filter: blur(0px);
        }
    }

    /* Options */
    .porsis-dropdown-option {
        background: transparent;
        color: #3A154F !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        font-weight: 500;
    }
    .porsis-dropdown-option .option-icon {
        color: #6B2D8C;
        transition: transform 0.2s ease;
    }
    .porsis-dropdown-option:hover, .porsis-dropdown-option:focus {
        background-color: #F3E8FF !important;
        color: #4A154B !important;
        transform: translateX(3px);
        outline: none;
    }
    .porsis-dropdown-option:hover .option-icon {
        transform: scale(1.1);
    }
    .porsis-dropdown-option:active {
        transform: scale(0.97);
    }

    /* Selected Option */
    .porsis-dropdown-option.is-selected {
        background: linear-gradient(135deg, #3A154F 0%, #6B2D8C 100%) !important;
        color: #FFFFFF !important;
        font-weight: 600 !important;
        box-shadow: 0 4px 12px rgba(107, 45, 140, 0.22) !important;
    }
    .porsis-dropdown-option.is-selected .option-icon,
    .porsis-dropdown-option.is-selected .option-label,
    .porsis-dropdown-option.is-selected .selected-check-icon {
        color: #FFFFFF !important;
    }

    /* Status Input Highlights */
    .porsis-trigger-empty {
        border-color: #FCD34D !important;
        background: #FFFDF5 !important;
    }
    .porsis-trigger-filled {
        border-color: #86EFAC !important;
        background: #F0FDF4 !important;
    }

    :root {
        --public-navbar-height: 72px;
    }

    .porsis-sticky-tracker {
        top: calc(var(--public-navbar-height, 72px) + 12px) !important;
        z-index: 1010 !important;
        background: rgba(255, 255, 255, 0.98) !important;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(14px) !important;
        -webkit-backdrop-filter: blur(14px) !important;
        border: 1.5px solid rgba(233, 216, 253, 0.9) !important;
        box-shadow: 0 10px 25px -5px rgba(107, 45, 140, 0.1), 0 4px 10px rgba(0, 0, 0, 0.04) !important;
        transition: top 0.2s ease, box-shadow 0.2s ease;
        z-index: 1020;
    }

    .porsis-jump-row {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }
    .porsis-jump-row::-webkit-scrollbar {
        display: none;
    }

    .jump-nav-btn {
        flex: 1 1 auto;
        min-width: fit-content;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.25rem;
        padding: 0.35rem 0.65rem;
        font-size: 0.74rem;
        font-weight: 600;
        border-radius: 9999px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        color: #475569;
        text-decoration: none;
        cursor: pointer;
        user-select: none;
        transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .jump-nav-btn:hover {
        background: #FAF5FF;
        border-color: #D8B4FE;
        color: #6B2D8C;
        transform: translateY(-1px);
    }
    .jump-nav-btn:active {
        transform: translateY(0);
    }
    .jump-nav-btn.active, .jump-nav-btn.porsis-jump-active {
        background: #6B2D8C !important;
        border-color: #6B2D8C !important;
        color: #FFFFFF !important;
        box-shadow: 0 4px 12px rgba(107, 45, 140, 0.25) !important;
    }
    .jump-nav-btn.active .badge, .jump-nav-btn.porsis-jump-active .badge {
        background: rgba(255, 255, 255, 0.25) !important;
        color: #FFFFFF !important;
        border: 1px solid rgba(255, 255, 255, 0.35) !important;
    }

    .porsis-section-focus {
        animation: porsisSectionGlow 1.25s ease-out forwards;
    }

    @keyframes porsisSectionGlow {
        0% {
            box-shadow: 0 0 0 3.5px rgba(147, 51, 234, 0.45), 0 8px 24px rgba(107, 45, 140, 0.18) !important;
            border-color: #A855F7 !important;
        }
        100% {
            box-shadow: 0 .125rem .25rem rgba(0,0,0,.075) !important;
            border-color: #ECE7F5 !important;
        }
    }

    @media (max-width: 991.98px) {
        :root {
            --public-navbar-height: 60px;
        }
        .porsis-sticky-tracker {
            top: calc(var(--public-navbar-height, 60px) + 8px) !important;
        }
    }

    @media (max-width: 576px) {
        :root {
            --public-navbar-height: 56px;
        }
        .container {
            padding-left: 0.85rem !important;
            padding-right: 0.85rem !important;
        }
        .porsis-header-card {
            padding: 1rem 0.95rem !important;
            border-radius: 1.15rem !important;
        }
        .porsis-sticky-tracker {
            top: calc(var(--public-navbar-height, 56px) + 6px) !important;
            padding: 0.55rem 0.75rem !important;
            border-radius: 0.95rem !important;
            box-shadow: 0 6px 20px rgba(107, 45, 140, 0.12) !important;
        }
        .jump-nav-btn {
            padding: 0.28rem 0.45rem !important;
            font-size: 0.7rem !important;
            gap: 0.2rem !important;
        }
        .jump-nav-btn .badge {
            font-size: 0.65rem !important;
            padding: 0.12rem 0.35rem !important;
        }
        .card.p-3.p-md-4 {
            padding: 1.15rem 0.95rem !important;
            border-radius: 1.15rem !important;
        }
    }

    /* Scroll offset untuk target anchor #section-1 s/d #section-4 agar tidak tertutup header & sticky tracker */
    #section-1, #section-2, #section-3, #section-4 {
        scroll-margin-top: calc(var(--public-navbar-height, 72px) + 120px);
        transition: box-shadow 0.3s ease, border-color 0.3s ease;
    }
    @media (max-width: 991.98px) {
        #section-1, #section-2, #section-3, #section-4 {
            scroll-margin-top: calc(var(--public-navbar-height, 60px) + 120px);
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Sinkronisasi otomatis posisi sticky tracker dengan tinggi navbar aktual
        const publicNavbar = document.querySelector('.navbar-azhar');
        function syncNavbarOffset() {
            if (publicNavbar) {
                const navHeight = publicNavbar.offsetHeight || 72;
                document.documentElement.style.setProperty('--public-navbar-height', navHeight + 'px');
            }
        }
        syncNavbarOffset();
        window.addEventListener('resize', syncNavbarOffset);
        window.addEventListener('orientationchange', syncNavbarOffset);

        const fields = document.querySelectorAll('.track-field');
        const progressBar = document.getElementById('progressBarFill');
        const statFilledCount = document.getElementById('statFilledCount');
        const statTotalCount = document.getElementById('statTotalCount');
        const statSummaryText = document.getElementById('statSummaryText');
        const mainStatusBadge = document.getElementById('mainStatusBadge');
        const mainPercentText = document.getElementById('mainPercentText');

        function updateIndicators() {
            let filledCount = 0;
            let totalTracked = 0;
            let requiredTotal = 0;
            let requiredFilled = 0;

            const sectionStats = {
                1: { filled: 0, total: 0, reqFilled: 0, reqTotal: 0 },
                2: { filled: 0, total: 0, reqFilled: 0, reqTotal: 0 },
                3: { filled: 0, total: 0, reqFilled: 0, reqTotal: 0 },
                4: { filled: 0, total: 0, reqFilled: 0, reqTotal: 0 }
            };

            // Nama lengkap selalu terhitung 1 terisi (karena readonly dari PORMIN)
            filledCount += 1;
            totalTracked += 1;
            requiredTotal += 1;
            requiredFilled += 1;
            sectionStats[1].filled += 1;
            sectionStats[1].total += 1;
            sectionStats[1].reqFilled += 1;
            sectionStats[1].reqTotal += 1;

            fields.forEach(function (field) {
                const section = parseInt(field.getAttribute('data-section')) || 1;
                const isRequired = field.getAttribute('data-required') === 'true' || field.hasAttribute('required');
                const fieldName = field.getAttribute('name');

                let isFilled = false;
                if (field.type === 'file') {
                    isFilled = (field.files && field.files.length > 0) || field.getAttribute('data-has-existing') === 'true';
                } else {
                    isFilled = field.value && field.value.trim() !== '';
                }

                totalTracked++;
                sectionStats[section].total++;

                if (isRequired) {
                    requiredTotal++;
                    sectionStats[section].reqTotal++;
                }

                if (isFilled) {
                    filledCount++;
                    sectionStats[section].filled++;
                    if (isRequired) {
                        requiredFilled++;
                        sectionStats[section].reqFilled++;
                    }

                    field.classList.remove('porsis-input-empty');
                    field.classList.add('porsis-input-filled');
                } else {
                    field.classList.remove('porsis-input-filled');
                    if (isRequired) {
                        field.classList.add('porsis-input-empty');
                    } else {
                        field.classList.remove('porsis-input-empty');
                    }
                }

                // Update styling jika input adalah dropdown custom
                const dropdownContainer = field.closest('.porsis-dropdown-container');
                if (dropdownContainer) {
                    const trigger = dropdownContainer.querySelector('.porsis-dropdown-trigger');
                    if (trigger) {
                        if (isFilled) {
                            trigger.classList.add('porsis-trigger-filled');
                            trigger.classList.remove('porsis-trigger-empty');
                        } else {
                            trigger.classList.remove('porsis-trigger-filled');
                            if (isRequired) {
                                trigger.classList.add('porsis-trigger-empty');
                            } else {
                                trigger.classList.remove('porsis-trigger-empty');
                            }
                        }
                    }
                }

                // Update Tag Indikator Label
                const tag = document.querySelector('.porsis-indicator-tag[data-for="' + fieldName + '"]');
                if (tag) {
                    if (isFilled) {
                        tag.className = 'porsis-indicator-tag porsis-tag-filled';
                        tag.innerHTML = '<i class="bi bi-check-circle-fill"></i> Terisi';
                    } else {
                        if (isRequired) {
                            tag.className = 'porsis-indicator-tag porsis-tag-empty';
                            tag.innerHTML = '<i class="bi bi-exclamation-circle-fill"></i> Belum Diisi';
                        } else {
                            tag.className = 'porsis-indicator-tag porsis-tag-optional';
                            tag.innerHTML = 'Opsional';
                        }
                    }
                }
            });

            // Update Section Badges & Jump Buttons
            for (let s = 1; s <= 4; s++) {
                const badge = document.getElementById('sec-badge-' + s);
                const jumpBadge = document.getElementById('jumpSec' + s);
                const st = sectionStats[s];

                if (s === 4) {
                    if (st.filled === 0) {
                        if (badge) {
                            badge.className = 'badge rounded-pill px-3 py-1.5 fw-medium bg-light text-muted border';
                            badge.innerHTML = '<i class="bi bi-info-circle me-1"></i> Opsional';
                        }
                        if (jumpBadge) {
                            jumpBadge.className = 'badge rounded-pill bg-light text-muted border ms-1';
                            jumpBadge.innerHTML = '<span class="d-none d-sm-inline">Opsional</span><span class="d-inline d-sm-none" style="font-size:0.65rem;">Opt</span>';
                        }
                    } else {
                        if (badge) {
                            badge.className = 'badge rounded-pill px-3 py-1.5 fw-bold bg-success text-white';
                            badge.innerHTML = '<i class="bi bi-check2-circle me-1"></i> ' + st.filled + ' Terisi';
                        }
                        if (jumpBadge) {
                            jumpBadge.className = 'badge rounded-pill bg-success text-white ms-1';
                            jumpBadge.innerHTML = st.filled + '<span class="d-none d-sm-inline"> Terisi</span>';
                        }
                    }
                } else {
                    const isAllRequiredDone = (st.reqFilled === st.reqTotal);
                    const missingReq = Math.max(0, st.reqTotal - st.reqFilled);

                    if (isAllRequiredDone) {
                        if (badge) {
                            badge.className = 'badge rounded-pill px-3 py-1.5 fw-bold bg-success text-white';
                            badge.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Data Wajib Lengkap (' + st.filled + ' Terisi)';
                        }
                        if (jumpBadge) {
                            jumpBadge.className = 'badge rounded-pill bg-success text-white ms-1';
                            jumpBadge.innerHTML = '<i class="bi bi-check2"></i><span class="d-none d-sm-inline ms-0.5"> Lengkap</span>';
                        }
                    } else {
                        if (badge) {
                            badge.className = 'badge rounded-pill px-3 py-1.5 fw-bold bg-warning text-dark';
                            badge.innerHTML = '<i class="bi bi-exclamation-circle me-1"></i> Sisa ' + missingReq + ' Data Wajib';
                        }
                        if (jumpBadge) {
                            jumpBadge.className = 'badge rounded-pill bg-warning text-dark ms-1';
                            jumpBadge.innerHTML = '<span class="d-none d-sm-inline">Sisa </span>' + missingReq + '<span class="d-none d-sm-inline"> Wajib</span>';
                        }
                    }
                }
            }

            // Hitung Persentase Proporsional & Nyaman Dilihat
            let percentage = 0;
            const remainingRequired = Math.max(0, requiredTotal - requiredFilled);

            if (requiredTotal > 0) {
                // Bobot 80% untuk data wajib utama
                const reqScore = (requiredFilled / requiredTotal) * 80;

                // Bobot 20% bonus untuk data pelengkap/opsional (maksimal 10 kolom pelengkap sudah beri 20% penuh)
                const optionalFilled = Math.max(0, filledCount - requiredFilled);
                const optScore = Math.min(20, (optionalFilled / 10) * 20);

                const rawPercent = Math.round(reqScore + optScore);

                if (remainingRequired === 0) {
                    // Semua data wajib beres! Langsung 95% - 100%
                    percentage = Math.max(95, Math.min(100, rawPercent));
                } else {
                    // Masih ada data wajib yang belum diisi
                    percentage = Math.min(90, Math.max(15, rawPercent));
                }
            }

            if (progressBar) {
                progressBar.style.width = percentage + '%';
                progressBar.setAttribute('aria-valuenow', percentage);
            }
            if (statFilledCount) statFilledCount.textContent = filledCount;
            if (mainPercentText) mainPercentText.textContent = percentage + '%';

            const statReqStatus = document.getElementById('statReqStatus');
            if (statReqStatus) {
                if (remainingRequired === 0) {
                    statReqStatus.className = 'fw-semibold text-success';
                    statReqStatus.innerHTML = '<i class="bi bi-check-circle-fill"></i> <span class="d-none d-sm-inline">Data Wajib </span>Lengkap';
                } else {
                    statReqStatus.className = 'fw-semibold text-warning-emphasis';
                    statReqStatus.innerHTML = '<i class="bi bi-exclamation-circle-fill text-warning"></i> Sisa ' + remainingRequired + ' <span class="d-none d-sm-inline">Data </span>Wajib';
                }
            }

            if (mainStatusBadge) {
                if (remainingRequired === 0 && requiredTotal > 0) {
                    mainStatusBadge.className = 'badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 rounded-pill fw-bold';
                    mainStatusBadge.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Data Lengkap (' + percentage + '%)';
                } else {
                    mainStatusBadge.className = 'badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1.5 rounded-pill fw-bold';
                    mainStatusBadge.innerHTML = '<i class="bi bi-clock-history me-1"></i> Belum Lengkap (' + percentage + '%)';
                }
            }
        }

        // Auto-format titik ribuan untuk nominal uang (misal: 10000 -> 10.000)
        function formatRibuan(val) {
            if (!val) return '';
            const digits = val.toString().replace(/\D/g, '');
            if (!digits) return '';
            return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        const currencyInputs = document.querySelectorAll('.currency-input');
        currencyInputs.forEach(function (input) {
            if (input.value) {
                input.value = formatRibuan(input.value);
            }
            input.addEventListener('input', function () {
                const curPos = this.selectionStart;
                const oldLen = this.value.length;
                this.value = formatRibuan(this.value);
                const newLen = this.value.length;
                if (curPos !== null) {
                    const diff = newLen - oldLen;
                    this.setSelectionRange(curPos + diff, curPos + diff);
                }
                updateIndicators();
            });
        });

        // Jalankan saat load awal
        updateIndicators();

        // Pasang event listener realtime pada setiap input
        fields.forEach(function (field) {
            field.addEventListener('input', updateIndicators);
            field.addEventListener('change', updateIndicators);
            field.addEventListener('keyup', updateIndicators);
        });

        // Auto-Scroll Interaktif saat Mengklik Tab Siswa, Ayah, Ibu, Wali
        const jumpButtons = document.querySelectorAll('.jump-nav-btn');
        jumpButtons.forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const targetSelector = this.getAttribute('data-target') || this.getAttribute('href');
                const targetElement = document.querySelector(targetSelector);
                if (!targetElement) return;

                const tracker = document.querySelector('.porsis-sticky-tracker');
                const trackerHeight = tracker ? tracker.offsetHeight : 0;
                const navbar = document.querySelector('.navbar-azhar');
                const navbarHeight = navbar ? navbar.offsetHeight : 0;

                // Total offset agar target card berada tepat di bawah sticky tracker dengan padding yang pas
                const totalOffset = navbarHeight + trackerHeight + 12;

                const targetTop = targetElement.getBoundingClientRect().top + window.pageYOffset;
                const finalScrollTop = Math.max(0, targetTop - totalOffset);

                window.scrollTo({
                    top: finalScrollTop,
                    behavior: 'smooth'
                });

                // Update active tab visual
                jumpButtons.forEach(b => b.classList.remove('active', 'porsis-jump-active'));
                this.classList.add('active', 'porsis-jump-active');

                // Efek glow fokus halus pada target card
                targetElement.classList.remove('porsis-section-focus');
                void targetElement.offsetWidth; // trigger reflow
                targetElement.classList.add('porsis-section-focus');
            });
        });

        // ScrollSpy otomatis memperbarui status aktif tab saat user scroll mandiri
        let isScrollSpyTicking = false;
        window.addEventListener('scroll', function () {
            if (!isScrollSpyTicking) {
                window.requestAnimationFrame(function () {
                    const tracker = document.querySelector('.porsis-sticky-tracker');
                    const trackerHeight = tracker ? tracker.offsetHeight : 0;
                    const navbar = document.querySelector('.navbar-azhar');
                    const navbarHeight = navbar ? navbar.offsetHeight : 0;
                    const threshold = navbarHeight + trackerHeight + 50;

                    const sections = [1, 2, 3, 4];
                    let activeSec = 1;

                    sections.forEach(function (s) {
                        const el = document.getElementById('section-' + s);
                        if (el) {
                            const top = el.getBoundingClientRect().top;
                            if (top <= threshold) {
                                activeSec = s;
                            }
                        }
                    });

                    jumpButtons.forEach(function (btn) {
                        const target = btn.getAttribute('data-target') || btn.getAttribute('href');
                        if (target === '#section-' + activeSec) {
                            btn.classList.add('active', 'porsis-jump-active');
                        } else {
                            btn.classList.remove('active', 'porsis-jump-active');
                        }
                    });

                    isScrollSpyTicking = false;
                });
                isScrollSpyTicking = true;
            }
        }, { passive: true });

        // Interaksi Custom Dropdown Menu (Template Framer Motion / Shadcn style)
        document.addEventListener('click', function(e) {
            const trigger = e.target.closest('.porsis-dropdown-trigger');
            const option = e.target.closest('.porsis-dropdown-option');

            if (trigger) {
                const container = trigger.closest('.porsis-dropdown-container');
                const wasOpen = container.classList.contains('is-open');
                document.querySelectorAll('.porsis-dropdown-container.is-open').forEach(c => {
                    if (c !== container) {
                        c.classList.remove('is-open');
                        const b = c.querySelector('.porsis-dropdown-trigger');
                        if (b) b.setAttribute('aria-expanded', 'false');
                    }
                });
                container.classList.toggle('is-open', !wasOpen);
                trigger.setAttribute('aria-expanded', !wasOpen ? 'true' : 'false');
                e.stopPropagation();
                return;
            }

            if (option) {
                const container = option.closest('.porsis-dropdown-container');
                const input = container.querySelector('.porsis-dropdown-input');
                const triggerBtn = container.querySelector('.porsis-dropdown-trigger');
                const labelText = triggerBtn.querySelector('.porsis-dropdown-text');
                const iconContainer = triggerBtn.querySelector('.porsis-dropdown-icon');

                const val = option.dataset.value || '';
                const label = option.dataset.label || '';
                const icon = option.dataset.icon || '';

                input.value = val;
                labelText.textContent = label;
                labelText.classList.remove('porsis-text-placeholder', 'text-white-50');
                labelText.classList.add('porsis-text-selected', 'fw-semibold');

                if (icon) {
                    iconContainer.className = icon + ' porsis-dropdown-icon';
                }

                container.querySelectorAll('.porsis-dropdown-option').forEach(opt => {
                    const isCur = (opt === option);
                    opt.classList.toggle('is-selected', isCur);
                    let check = opt.querySelector('.selected-check-icon');
                    if (isCur && !check) {
                        check = document.createElement('i');
                        check.className = 'bi bi-check-circle-fill ms-auto small selected-check-icon';
                        opt.appendChild(check);
                    } else if (!isCur && check) {
                        check.remove();
                    }
                });

                container.classList.remove('is-open');
                triggerBtn.setAttribute('aria-expanded', 'false');

                // Dispatch events untuk sinkronisasi live indicator
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
                e.stopPropagation();
                return;
            }

            // Klik di luar: tutup semua dropdown yang terbuka
            document.querySelectorAll('.porsis-dropdown-container.is-open').forEach(c => {
                c.classList.remove('is-open');
                const btn = c.querySelector('.porsis-dropdown-trigger');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            });
        });

        // Tutup saat tombol Escape ditekan
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.porsis-dropdown-container.is-open').forEach(c => {
                    c.classList.remove('is-open');
                    const btn = c.querySelector('.porsis-dropdown-trigger');
                    if (btn) btn.setAttribute('aria-expanded', 'false');
                });
            }
        });

        // Pratinjau upload foto real-time
        const photoInput = document.getElementById('photo');
        if (photoInput) {
            photoInput.addEventListener('change', function (e) {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function (evt) {
                        let img = document.getElementById('previewPhoto');
                        const placeholder = document.getElementById('placeholderPhoto');
                        if (!img && placeholder) {
                            placeholder.remove();
                            img = document.createElement('img');
                            img.id = 'previewPhoto';
                            img.className = 'w-100 h-100 object-fit-cover';
                            photoInput.closest('.col-12').querySelector('.rounded-3').appendChild(img);
                        }
                        if (img) {
                            img.src = evt.target.result;
                        }
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }
    });
</script>
@endpush
@endsection
