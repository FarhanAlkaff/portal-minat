@extends('layouts.admin')
@section('title', 'Edit Biodata PORSIS - ' . $student->full_name)

@section('content')
<div class="d-flex flex-column gap-3" style="max-width: 1040px;">
    <!-- Breadcrumb -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('admin.students.show', $student->id) }}" class="text-decoration-none text-muted small hover-purple">
                    <i class="bi bi-arrow-left"></i> Kembali ke Detail Siswa
                </a>
            </div>
            <h1 class="h4 fw-bold text-dark mb-0">Edit Biodata Murid (PORSIS)</h1>
            <p class="text-secondary small mb-0">Perbarui arsip data pokok dan data orang tua murid.</p>
        </div>
    </div>

    <!-- STICKY PENANDA KELENGKAPAN REAL-TIME -->
    <div class="card border-0 rounded-4 shadow-sm p-3 mb-2 bg-white sticky-top porsis-sticky-tracker" style="top: 15px; z-index: 1020; border: 1.5px solid #E9D8FD !important; box-shadow: 0 10px 25px -5px rgba(107, 45, 140, 0.12) !important;">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2.5 mb-2">
            <div class="d-flex align-items-center gap-2.5">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 34px; height: 34px; background: linear-gradient(135deg, #6B2D8C, #9333EA);">
                    <i class="bi bi-ui-checks-grid"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <strong class="text-dark small">Penanda Pengisian Kolom PORSIS</strong>
                        <span class="badge rounded-pill bg-light text-dark border px-2.5 py-1" style="font-size: 0.72rem;">
                            <span id="statFilledCount">0</span> Kolom Terisi • <span id="statReqStatus" class="fw-semibold text-warning-emphasis">Memuat status...</span>
                        </span>
                    </div>
                    <div class="text-muted" style="font-size: 0.73rem;">
                        <span class="text-success fw-semibold"><i class="bi bi-check-circle-fill"></i> Hijau: Terisi</span>
                        <span class="mx-1">•</span>
                        <span class="text-warning-emphasis fw-semibold"><i class="bi bi-exclamation-circle-fill text-warning"></i> Kuning: Belum Diisi</span>
                    </div>
                </div>
            </div>

        <!-- Baris 2: Quick Navigation (Horizontal Scrollable pada HP) -->
        <div class="d-flex align-items-center gap-1.5 overflow-x-auto text-nowrap mb-2 py-0.5 porsis-jump-row" style="-webkit-overflow-scrolling: touch; scrollbar-width: none;">
            <a href="#section-1" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-nowrap jump-nav-btn" style="font-size: 0.72rem;">
                1. Siswa <span class="badge rounded-pill bg-secondary ms-1" id="jumpSec1">0/0</span>
            </a>
            <a href="#section-2" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-nowrap jump-nav-btn" style="font-size: 0.72rem;">
                2. Ayah <span class="badge rounded-pill bg-secondary ms-1" id="jumpSec2">0/0</span>
            </a>
            <a href="#section-3" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-nowrap jump-nav-btn" style="font-size: 0.72rem;">
                3. Ibu <span class="badge rounded-pill bg-secondary ms-1" id="jumpSec3">0/0</span>
            </a>
            <a href="#section-4" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-nowrap jump-nav-btn" style="font-size: 0.72rem;">
                4. Wali <span class="badge rounded-pill bg-secondary ms-1" id="jumpSec4">Opsional</span>
            </a>
        </div>

        <div class="progress" style="height: 6px; border-radius: 9999px; background-color: #F1F5F9;">
            <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" id="progressBarFill" style="width: {{ $student->completion_percentage }}%;" aria-valuenow="{{ $student->completion_percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-4 shadow-sm p-3 mb-0">
            <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon periksa kembali input berikut:</div>
            <ul class="mb-0 small ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.students.update', $student->id) }}" id="porsisEditForm">
        @csrf
        @method('PUT')

        <!-- SECTION 0: AKADEMIK PORSIS -->
        <div class="card border-0 rounded-4 shadow-sm p-3 p-md-4 mb-3 bg-white">
            <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">Informasi Akademik PORSIS</h5>
            <div class="row g-3">
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nomor Induk Siswa (NIS)</span>
                        <span class="porsis-indicator-tag" data-for="student_number"></span>
                    </label>
                    <input type="text" name="student_number" id="student_number" class="form-control track-field" data-section="0" data-required="false" value="{{ old('student_number', $student->student_number) }}" placeholder="NIS">
                </div>
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1">Status Murid</label>
                    <x-dropdown-menu 
                        name="status" 
                        id="status" 
                        :value="$student->status" 
                        :required="true" 
                        :options="[
                            ['value' => 'Aktif', 'label' => 'Aktif', 'icon' => 'bi bi-check-circle-fill text-success'],
                            ['value' => 'Lulus', 'label' => 'Lulus', 'icon' => 'bi bi-mortarboard-fill text-primary'],
                            ['value' => 'Mutasi', 'label' => 'Mutasi', 'icon' => 'bi bi-arrow-left-right text-warning'],
                            ['value' => 'Mengundurkan Diri', 'label' => 'Mengundurkan Diri', 'icon' => 'bi bi-x-circle-fill text-danger'],
                        ]" 
                    />
                </div>
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1">Tahun Ajaran</label>
                    <select name="academic_year_id" class="form-select" required>
                        @foreach($academicYears as $y)
                            <option value="{{ $y->id }}" {{ old('academic_year_id', $student->academic_year_id) == $y->id ? 'selected' : '' }}>TA {{ $y->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1">Grade / Jenjang</label>
                    <select name="grade_id" class="form-select" required>
                        @foreach($grades as $g)
                            <option value="{{ $g->id }}" {{ old('grade_id', $student->grade_id) == $g->id ? 'selected' : '' }}>{{ $g->code }} - {{ $g->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6">
                    <label class="form-label fw-bold text-dark small mb-1">Kampus</label>
                    <select name="campus_id" class="form-select" required>
                        @foreach($campuses as $c)
                            <option value="{{ $c->id }}" {{ old('campus_id', $student->campus_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- SECTION 1: BIODATA SISWA -->
        <div class="card border-0 rounded-4 shadow-sm p-3 p-md-4 mb-3 bg-white" id="section-1">
            <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom flex-wrap gap-2">
                <h5 class="fw-bold text-dark mb-0">1. Biodata Pribadi Siswa</h5>
                <span class="badge rounded-pill px-3 py-1.5 fw-bold" id="sec-badge-1" style="font-size: 0.75rem;">Memuat...</span>
            </div>

            <div class="row g-3">
                <div class="col-12 col-sm-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nama Lengkap Murid <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="full_name"></span>
                    </label>
                    <input type="text" name="full_name" id="full_name" class="form-control track-field" data-section="1" data-required="true" required value="{{ old('full_name', $student->full_name) }}">
                </div>
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nama Panggilan</span>
                        <span class="porsis-indicator-tag" data-for="nickname"></span>
                    </label>
                    <input type="text" name="nickname" id="nickname" class="form-control track-field" data-section="1" data-required="false" value="{{ old('nickname', $student->nickname) }}">
                </div>
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Jenis Kelamin <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="gender"></span>
                    </label>
                    <x-dropdown-menu 
                        name="gender" 
                        id="gender" 
                        :value="$student->gender" 
                        :section="1" 
                        :required="true" 
                        :options="[
                            ['value' => 'L', 'label' => 'Laki-laki', 'icon' => 'bi bi-gender-male text-info'],
                            ['value' => 'P', 'label' => 'Perempuan', 'icon' => 'bi bi-gender-female text-danger'],
                        ]" 
                    />
                </div>

                <div class="col-12 col-sm-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>NIK Murid <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="nik"></span>
                    </label>
                    <input type="text" name="nik" id="nik" class="form-control track-field" data-section="1" data-required="true" value="{{ old('nik', $student->nik) }}">
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>NISN</span>
                        <span class="porsis-indicator-tag" data-for="nisn"></span>
                    </label>
                    <input type="text" name="nisn" id="nisn" class="form-control track-field" data-section="1" data-required="false" value="{{ old('nisn', $student->nisn) }}">
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nomor Kartu Keluarga (KK) <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="kk_number"></span>
                    </label>
                    <input type="text" name="kk_number" id="kk_number" class="form-control track-field" data-section="1" data-required="true" value="{{ old('kk_number', $student->kk_number) }}">
                </div>

                <div class="col-12 col-sm-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Tempat Lahir <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="birth_place"></span>
                    </label>
                    <input type="text" name="birth_place" id="birth_place" class="form-control track-field" data-section="1" data-required="true" required value="{{ old('birth_place', $student->birth_place) }}">
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Tanggal Lahir <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="birth_date"></span>
                    </label>
                    <input type="date" name="birth_date" id="birth_date" class="form-control track-field" data-section="1" data-required="true" required value="{{ old('birth_date', $student->birth_date?->format('Y-m-d')) }}">
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nomor Akta Kelahiran <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="birth_cert_no"></span>
                    </label>
                    <input type="text" name="birth_cert_no" id="birth_cert_no" class="form-control track-field" data-section="1" data-required="true" value="{{ old('birth_cert_no', $student->birth_cert_no) }}">
                </div>

                <div class="col-12 col-sm-3">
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
                <div class="col-12 col-sm-3">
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
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Anak Ke- <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="child_order"></span>
                    </label>
                    <input type="number" name="child_order" id="child_order" min="1" class="form-control track-field" data-section="1" data-required="true" required value="{{ old('child_order', $student->child_order) }}">
                </div>
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Jumlah Saudara</span>
                        <span class="porsis-indicator-tag" data-for="siblings_count"></span>
                    </label>
                    <input type="number" name="siblings_count" id="siblings_count" min="0" class="form-control track-field" data-section="1" data-required="false" value="{{ old('siblings_count', $student->siblings_count) }}">
                </div>

                <div class="col-12 col-sm-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Email</span>
                        <span class="porsis-indicator-tag" data-for="email"></span>
                    </label>
                    <input type="email" name="email" id="email" class="form-control track-field" data-section="1" data-required="false" value="{{ old('email', $student->email) }}">
                </div>
                <div class="col-12 col-sm-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Telepon / HP <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="phone"></span>
                    </label>
                    <input type="text" name="phone" id="phone" class="form-control track-field" data-section="1" data-required="true" required value="{{ old('phone', $student->phone) }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Alamat Tempat Tinggal <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="address"></span>
                    </label>
                    <textarea name="address" id="address" class="form-control track-field" data-section="1" data-required="true" rows="2" required>{{ old('address', $student->address) }}</textarea>
                </div>
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>RT / RW</span>
                        <span class="porsis-indicator-tag" data-for="rt_rw"></span>
                    </label>
                    <input type="text" name="rt_rw" id="rt_rw" class="form-control track-field" data-section="1" data-required="false" value="{{ old('rt_rw', $student->rt_rw) }}">
                </div>
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Kelurahan</span>
                        <span class="porsis-indicator-tag" data-for="kelurahan"></span>
                    </label>
                    <input type="text" name="kelurahan" id="kelurahan" class="form-control track-field" data-section="1" data-required="false" value="{{ old('kelurahan', $student->kelurahan) }}">
                </div>
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Kecamatan</span>
                        <span class="porsis-indicator-tag" data-for="kecamatan"></span>
                    </label>
                    <input type="text" name="kecamatan" id="kecamatan" class="form-control track-field" data-section="1" data-required="false" value="{{ old('kecamatan', $student->kecamatan) }}">
                </div>
                <div class="col-12 col-sm-3">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Kode Pos</span>
                        <span class="porsis-indicator-tag" data-for="postal_code"></span>
                    </label>
                    <input type="text" name="postal_code" id="postal_code" class="form-control track-field" data-section="1" data-required="false" value="{{ old('postal_code', $student->postal_code) }}">
                </div>

                <div class="col-12 col-sm-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nama Kakek</span>
                        <span class="porsis-indicator-tag" data-for="grandfather_name"></span>
                    </label>
                    <input type="text" name="grandfather_name" id="grandfather_name" class="form-control track-field" data-section="1" data-required="false" value="{{ old('grandfather_name', $student->grandfather_name) }}">
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Moda Transport</span>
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
                <div class="col-12 col-sm-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Cita-cita</span>
                        <span class="porsis-indicator-tag" data-for="aspiration"></span>
                    </label>
                    <input type="text" name="aspiration" id="aspiration" class="form-control track-field" data-section="1" data-required="false" value="{{ old('aspiration', $student->aspiration) }}">
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Berat Badan (kg)</span>
                        <span class="porsis-indicator-tag" data-for="weight"></span>
                    </label>
                    <input type="number" name="weight" id="weight" class="form-control track-field" data-section="1" data-required="false" value="{{ old('weight', $student->weight) }}" placeholder="Contoh: 20">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Tinggi Badan (cm)</span>
                        <span class="porsis-indicator-tag" data-for="height"></span>
                    </label>
                    <input type="number" name="height" id="height" class="form-control track-field" data-section="1" data-required="false" value="{{ old('height', $student->height) }}" placeholder="Contoh: 115">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Jarak ke Sekolah (km)</span>
                        <span class="porsis-indicator-tag" data-for="distance_to_school"></span>
                    </label>
                    <input type="number" name="distance_to_school" id="distance_to_school" class="form-control track-field" data-section="1" data-required="false" value="{{ old('distance_to_school', $student->distance_to_school) }}" placeholder="Contoh: 4">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nomor KKS (Jika Ada)</span>
                        <span class="porsis-indicator-tag" data-for="kks_no"></span>
                    </label>
                    <input type="text" name="kks_no" id="kks_no" class="form-control track-field" data-section="1" data-required="false" value="{{ old('kks_no', $student->kks_no) }}" placeholder="Nomor Kartu Keluarga Sejahtera">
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

                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Asal Sekolah</span>
                        <span class="porsis-indicator-tag" data-for="previous_school"></span>
                    </label>
                    <input type="text" name="previous_school" id="previous_school" class="form-control track-field" data-section="1" data-required="false" value="{{ old('previous_school', $student->previous_school) }}">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nomor Ijazah</span>
                        <span class="porsis-indicator-tag" data-for="ijazah_no"></span>
                    </label>
                    <input type="text" name="ijazah_no" id="ijazah_no" class="form-control track-field" data-section="1" data-required="false" value="{{ old('ijazah_no', $student->ijazah_no) }}">
                </div>
            </div>
        </div>

        <!-- SECTION 2: BIODATA AYAH -->
        <div class="card border-0 rounded-4 shadow-sm p-3 p-md-4 mb-3 bg-white" id="section-2">
            <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom flex-wrap gap-2">
                <h5 class="fw-bold text-dark mb-0">2. Biodata Ayah Kandung</h5>
                <span class="badge rounded-pill px-3 py-1.5 fw-bold" id="sec-badge-2" style="font-size: 0.75rem;">Memuat...</span>
            </div>

            <div class="row g-3">
                <!-- Baris 1: Identitas Pokok Ayah (3 Kolom Simetris) -->
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>NIK Ayah <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="father_nik"></span>
                    </label>
                    <input type="text" name="father_nik" id="father_nik" class="form-control track-field" data-section="2" data-required="true" required value="{{ old('father_nik', $student->father_nik) }}">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nama Ayah <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="father_name"></span>
                    </label>
                    <input type="text" name="father_name" id="father_name" class="form-control track-field" data-section="2" data-required="true" required value="{{ old('father_name', $student->father_name) }}">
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
                        <span>Nomor HP Ayah <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="father_phone"></span>
                    </label>
                    <input type="text" name="father_phone" id="father_phone" class="form-control track-field" data-section="2" data-required="true" required value="{{ old('father_phone', $student->father_phone) }}">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Pendidikan Ayah <span class="text-danger">*</span></span>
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

                <!-- Baris 3: Pekerjaan & Penghasilan Ayah (2 Kolom Lebar Seimbang) -->
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Pekerjaan Ayah <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="father_job"></span>
                    </label>
                    <input type="text" name="father_job" id="father_job" class="form-control track-field" data-section="2" data-required="true" required value="{{ old('father_job', $student->father_job) }}">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Penghasilan Ayah <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="father_income"></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0">Rp</span>
                        <input type="text" name="father_income" id="father_income" class="form-control border-start-0 track-field currency-input" data-section="2" data-required="true" required value="{{ old('father_income', $student->father_income) }}" placeholder="10.000.000">
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 3: BIODATA IBU -->
        <div class="card border-0 rounded-4 shadow-sm p-3 p-md-4 mb-3 bg-white" id="section-3">
            <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom flex-wrap gap-2">
                <h5 class="fw-bold text-dark mb-0">3. Biodata Ibu Kandung</h5>
                <span class="badge rounded-pill px-3 py-1.5 fw-bold" id="sec-badge-3" style="font-size: 0.75rem;">Memuat...</span>
            </div>

            <div class="row g-3">
                <!-- Baris 1: Identitas Pokok Ibu (3 Kolom Simetris) -->
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>NIK Ibu <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="mother_nik"></span>
                    </label>
                    <input type="text" name="mother_nik" id="mother_nik" class="form-control track-field" data-section="3" data-required="true" required value="{{ old('mother_nik', $student->mother_nik) }}">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nama Ibu <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="mother_name"></span>
                    </label>
                    <input type="text" name="mother_name" id="mother_name" class="form-control track-field" data-section="3" data-required="true" required value="{{ old('mother_name', $student->mother_name) }}">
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
                        <span>Nomor HP Ibu <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="mother_phone"></span>
                    </label>
                    <input type="text" name="mother_phone" id="mother_phone" class="form-control track-field" data-section="3" data-required="true" required value="{{ old('mother_phone', $student->mother_phone) }}">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Pendidikan Ibu <span class="text-danger">*</span></span>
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

                <!-- Baris 3: Pekerjaan & Penghasilan Ibu (2 Kolom Lebar Seimbang) -->
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Pekerjaan Ibu <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="mother_job"></span>
                    </label>
                    <input type="text" name="mother_job" id="mother_job" class="form-control track-field" data-section="3" data-required="true" required value="{{ old('mother_job', $student->mother_job) }}">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Penghasilan Ibu <span class="text-danger">*</span></span>
                        <span class="porsis-indicator-tag" data-for="mother_income"></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0">Rp</span>
                        <input type="text" name="mother_income" id="mother_income" class="form-control border-start-0 track-field currency-input" data-section="3" data-required="true" required value="{{ old('mother_income', $student->mother_income) }}" placeholder="5.000.000">
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 4: BIODATA WALI MURID -->
        <div class="card border-0 rounded-4 shadow-sm p-3 p-md-4 mb-3 bg-white" id="section-4">
            <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom flex-wrap gap-2">
                <h5 class="fw-bold text-dark mb-0">4. Biodata Wali Murid (Opsional)</h5>
                <span class="badge rounded-pill px-3 py-1.5 fw-medium bg-light text-muted border" id="sec-badge-4" style="font-size: 0.75rem;">Opsional</span>
            </div>

            <div class="row g-3">
                <!-- Baris 1: Identitas Pokok Wali (3 Kolom Simetris) -->
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Hubungan Wali</span>
                        <span class="porsis-indicator-tag" data-for="guardian_relation"></span>
                    </label>
                    <input type="text" name="guardian_relation" id="guardian_relation" class="form-control track-field" data-section="4" data-required="false" value="{{ old('guardian_relation', $student->guardian_relation) }}" placeholder="Kakek, Paman, dll">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>NIK Wali</span>
                        <span class="porsis-indicator-tag" data-for="guardian_nik"></span>
                    </label>
                    <input type="text" name="guardian_nik" id="guardian_nik" class="form-control track-field" data-section="4" data-required="false" value="{{ old('guardian_nik', $student->guardian_nik) }}">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nama Wali</span>
                        <span class="porsis-indicator-tag" data-for="guardian_name"></span>
                    </label>
                    <input type="text" name="guardian_name" id="guardian_name" class="form-control track-field" data-section="4" data-required="false" value="{{ old('guardian_name', $student->guardian_name) }}">
                </div>

                <!-- Baris 2: Tanggal Lahir & Kontak Wali (2 Kolom Lebar Seimbang) -->
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Tanggal Lahir Wali</span>
                        <span class="porsis-indicator-tag" data-for="guardian_birth_date"></span>
                    </label>
                    <input type="date" name="guardian_birth_date" id="guardian_birth_date" class="form-control track-field" data-section="4" data-required="false" value="{{ old('guardian_birth_date', $student->guardian_birth_date?->format('Y-m-d')) }}">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Nomor HP Wali</span>
                        <span class="porsis-indicator-tag" data-for="guardian_phone"></span>
                    </label>
                    <input type="text" name="guardian_phone" id="guardian_phone" class="form-control track-field" data-section="4" data-required="false" value="{{ old('guardian_phone', $student->guardian_phone) }}">
                </div>

                <!-- Baris 3: Finansial, Pekerjaan & Pendidikan Wali (3 Kolom Simetris) -->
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
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1 d-flex align-items-center justify-content-between">
                        <span>Pekerjaan Wali</span>
                        <span class="porsis-indicator-tag" data-for="guardian_job"></span>
                    </label>
                    <input type="text" name="guardian_job" id="guardian_job" class="form-control track-field" data-section="4" data-required="false" value="{{ old('guardian_job', $student->guardian_job) }}">
                </div>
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
            </div>
        </div>

        <!-- Submit Button -->
        <div class="d-flex align-items-center justify-content-end gap-2 pb-4">
            <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-light rounded-pill px-4 border">Batal</a>
            <button type="submit" class="btn btn-azhar rounded-pill px-5 fw-bold shadow-sm">
                <i class="bi bi-save me-1"></i> Simpan Pembaruan
            </button>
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
        border-radius: 0.75rem !important; /* rounded-xl */
        box-shadow: 0 2px 6px rgba(107, 45, 140, 0.04) !important;
        backdrop-filter: blur(10px) !important;
        -webkit-backdrop-filter: blur(10px) !important;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        cursor: pointer;
        min-height: 44px;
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

    #section-1, #section-2, #section-3, #section-4 {
        scroll-margin-top: 100px;
    }

    @media (max-width: 576px) {
        .porsis-sticky-tracker {
            top: 5px !important;
            padding: 0.85rem !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const fields = document.querySelectorAll('.track-field');
        const progressBar = document.getElementById('progressBarFill');
        const statFilledCount = document.getElementById('statFilledCount');
        const statTotalCount = document.getElementById('statTotalCount');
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

            fields.forEach(function (field) {
                const section = parseInt(field.getAttribute('data-section')) || 1;
                const isRequired = field.getAttribute('data-required') === 'true' || field.hasAttribute('required');
                const fieldName = field.getAttribute('name');

                let isFilled = field.value && field.value.trim() !== '';

                if (sectionStats[section]) {
                    sectionStats[section].total++;
                    if (isRequired) sectionStats[section].reqTotal++;
                }
                totalTracked++;
                if (isRequired) requiredTotal++;

                if (isFilled) {
                    filledCount++;
                    if (sectionStats[section]) {
                        sectionStats[section].filled++;
                        if (isRequired) sectionStats[section].reqFilled++;
                    }
                    if (isRequired) requiredFilled++;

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

                // Update styling jika input adalah custom dropdown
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

                if (badge && st) {
                    if (s === 4) {
                        if (st.filled === 0) {
                            badge.className = 'badge rounded-pill px-3 py-1.5 fw-medium bg-light text-muted border';
                            badge.innerHTML = '<i class="bi bi-info-circle me-1"></i> Opsional';
                            if (jumpBadge) jumpBadge.textContent = 'Opsional';
                        } else {
                            badge.className = 'badge rounded-pill px-3 py-1.5 fw-bold bg-success text-white';
                            badge.innerHTML = '<i class="bi bi-check2-circle me-1"></i> ' + st.filled + ' Terisi';
                            if (jumpBadge) jumpBadge.textContent = st.filled + ' Terisi';
                        }
                    } else {
                        const isAllRequiredDone = (st.reqFilled === st.reqTotal);
                        const missingReq = Math.max(0, st.reqTotal - st.reqFilled);

                        if (isAllRequiredDone) {
                            badge.className = 'badge rounded-pill px-3 py-1.5 fw-bold bg-success text-white';
                            badge.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Data Wajib Lengkap (' + st.filled + ' Terisi)';
                            if (jumpBadge) jumpBadge.innerHTML = '<i class="bi bi-check2"></i> Lengkap';
                        } else {
                            badge.className = 'badge rounded-pill px-3 py-1.5 fw-bold bg-warning text-dark';
                            badge.innerHTML = '<i class="bi bi-exclamation-circle me-1"></i> Sisa ' + missingReq + ' Data Wajib';
                            if (jumpBadge) jumpBadge.textContent = 'Sisa ' + missingReq + ' Wajib';
                        }
                    }
                }
            }

            // Hitung Persentase Proporsional & Nyaman Dilihat
            let percentage = 0;
            const remainingRequired = Math.max(0, requiredTotal - requiredFilled);

            if (requiredTotal > 0) {
                const reqScore = (requiredFilled / requiredTotal) * 80;
                const optionalFilled = Math.max(0, filledCount - requiredFilled);
                const optScore = Math.min(20, (optionalFilled / 10) * 20);

                const rawPercent = Math.round(reqScore + optScore);

                if (remainingRequired === 0) {
                    percentage = Math.max(95, Math.min(100, rawPercent));
                } else {
                    percentage = Math.min(90, Math.max(15, rawPercent));
                }
            }

            if (progressBar) {
                progressBar.style.width = percentage + '%';
                progressBar.setAttribute('aria-valuenow', percentage);
            }
            if (statFilledCount) statFilledCount.textContent = filledCount;

            const statReqStatus = document.getElementById('statReqStatus');
            if (statReqStatus) {
                if (remainingRequired === 0) {
                    statReqStatus.className = 'fw-semibold text-success';
                    statReqStatus.innerHTML = '<i class="bi bi-check-circle-fill"></i> Data Wajib Lengkap (' + percentage + '%)';
                } else {
                    statReqStatus.className = 'fw-semibold text-warning-emphasis';
                    statReqStatus.innerHTML = '<i class="bi bi-exclamation-circle-fill text-warning"></i> Sisa ' + remainingRequired + ' Data Wajib (' + percentage + '%)';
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

        updateIndicators();

        fields.forEach(function (field) {
            field.addEventListener('input', updateIndicators);
            field.addEventListener('change', updateIndicators);
            field.addEventListener('keyup', updateIndicators);
        });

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
    });
</script>
@endpush
@endsection
