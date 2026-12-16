@extends('layouts.public')
@section('title', 'Pendaftaran Jalur Alumni')

@section('content')
<div class="container py-5" style="max-width: 860px;">
    <div class="text-center mb-4">
        <span class="badge rounded-pill px-3 py-1 mb-2 fw-semibold" style="background:#F3E8FF;color:#6B2D8C;">
            <i class="bi bi-mortarboard-fill me-1"></i> Jalur Alumni Al-Azhar Cairo Palembang
        </span>
        <h1 class="section-title mb-1">Pendaftaran Lanjut Jenjang (Alumni)</h1>
        <p class="text-muted small mb-0">
            Khusus murid aktif/alumni TK atau SD Al-Azhar Cairo Palembang. Data ditarik otomatis dari PORSIS tanpa mengisi formulir dari nol, lalu langsung masuk tahap penjadwalan observasi.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-4 shadow-xs">
            <strong>Terdapat kesalahan:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(!$student)
        {{-- LANGKAH 1: CARI DATA PORSIS BERDASARKAN NIS + TANGGAL LAHIR --}}
        <div class="card border-0 rounded-4 shadow-sm bg-white p-4 p-md-5" style="border: 1px solid #ECE7F5 !important;">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-search me-2 text-primary"></i>Langkah 1: Verifikasi Data Alumni</h5>
                    <small class="text-muted">Masukkan NIS PORSIS dan Tanggal Lahir ananda untuk menarik biodata otomatis</small>
                </div>
                <a href="{{ route('registration.create') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Form Murid Baru
                </a>
            </div>

            <form method="POST" action="{{ route('registration.alumni.lookup') }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label required">Nomor Induk Siswa (NIS)</label>
                    <input type="text" name="nis" class="form-control" value="{{ old('nis') }}" placeholder="Contoh: SD-2023-0001" required data-testid="alumni-nis-input">
                </div>
                <div class="col-md-6">
                    <label class="form-label required">Tanggal Lahir Anak</label>
                    <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}" required data-testid="alumni-birth-input">
                </div>
                <div class="col-12 text-end pt-2">
                    <button type="submit" class="btn btn-azhar rounded-pill px-4 py-2 fw-semibold text-white" data-testid="btn-alumni-lookup">
                        <i class="bi bi-search me-1"></i> Cari Data Siswa PORSIS
                    </button>
                </div>
            </form>
        </div>
    @else
        {{-- LANGKAH 2: DATA DITEMUKAN, PILIH JENJANG & KAMPUS TUJUAN --}}
        <div class="card border-0 rounded-4 shadow-sm bg-white p-4 p-md-5" style="border: 1px solid #ECE7F5 !important;">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold text-success mb-0"><i class="bi bi-check-circle-fill me-2"></i>Data Siswa PORSIS Ditemukan</h5>
                    <small class="text-muted">Periksa ringkasan biodata di bawah ini lalu pilih jenjang tujuan</small>
                </div>
                <a href="{{ route('registration.alumni') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    Ganti NIS
                </a>
            </div>

            <div class="row g-2 p-3 rounded-4 mb-4" style="background:#FAF7FC; border:1px solid #E9D8FD;">
                <div class="col-md-6">
                    <div class="small text-muted">Nama Lengkap</div>
                    <div class="fw-bold text-dark">{{ $student->full_name }}</div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">NIS / Jenjang Asal</div>
                    <div class="fw-semibold text-dark font-monospace">{{ $student->student_number }} ({{ $student->grade?->code ?? '-' }})</div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">Tanggal Lahir</div>
                    <div class="fw-semibold text-dark">{{ $student->birth_date?->format('d M Y') }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Nama Ayah</div>
                    <div class="text-dark">{{ $student->father_name ?: '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Nama Ibu</div>
                    <div class="text-dark">{{ $student->mother_name ?: '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">No. HP</div>
                    <div class="text-dark">{{ $student->phone ?: ($student->father_phone ?: '-') }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('registration.alumni.store') }}" class="row g-3">
                @csrf
                <input type="hidden" name="student_id" value="{{ $student->id }}">
                <input type="hidden" name="nis" value="{{ $student->student_number }}">
                <input type="hidden" name="birth_date" value="{{ $student->birth_date?->format('Y-m-d') }}">

                <div class="col-md-4">
                    <label class="form-label required">Tahun Ajaran Tujuan</label>
                    <select name="academic_year_id" class="form-select js-shadcn-select" required data-testid="alumni-year">
                        @foreach($years as $y)
                            <option value="{{ $y->id }}" @selected(old('academic_year_id', $years->firstWhere('is_active', true)?->id) == $y->id)>{{ $y->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label required">Jenjang / Grade Tujuan</label>
                    <select name="grade_id" class="form-select js-shadcn-select" required data-testid="alumni-grade">
                        @foreach($grades as $g)
                            <option value="{{ $g->id }}" @selected(old('grade_id') == $g->id)>{{ $g->code }} — {{ $g->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label required">Kampus Tujuan</label>
                    <select name="campus_id" class="form-select js-shadcn-select" required data-testid="alumni-campus">
                        @foreach($campuses as $c)
                            <option value="{{ $c->id }}" @selected(old('campus_id') == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="agreement" id="alumniAgreement" value="1" required data-testid="alumni-agreement">
                        <label class="form-check-label small" for="alumniAgreement">
                            Saya menyatakan data di atas benar dan ananda siap mengikuti jadwal observasi sesuai ketentuan panitia.
                        </label>
                    </div>
                </div>

                <div class="col-12 text-end pt-2">
                    <button type="submit" class="btn btn-azhar rounded-pill px-4 py-2 fw-semibold text-white" data-testid="btn-alumni-submit">
                        <i class="bi bi-check2-circle me-1"></i> Daftarkan Jalur Alumni
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>
@push('scripts')
    @include('partials.shadcn-select')
@endpush
@endsection
