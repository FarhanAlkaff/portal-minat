@extends('layouts.admin')
@section('title', 'PORSIS - Portal Siswa')

@section('content')
<div class="d-flex flex-column gap-3">
    <!-- Header Halaman & Aksi Cepat -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-purple-subtle text-purple border px-2.5 py-1" style="background:#F3E8FF;border-color:#E9D8FD !important;color:#6B2D8C;font-size:0.75rem;">
                    <i class="bi bi-mortarboard-fill me-1"></i> PORTAL SISWA (PORSIS)
                </span>
                <span class="text-muted small">• Terintegrasi dengan PORMIN</span>
            </div>
            <h1 class="h4 fw-bold text-dark mb-0">Manajemen Data Murid (PORSIS)</h1>
            <p class="text-secondary small mb-0">Kelola arsip buku induk murid yang telah resmi diterima, data kependudukan OTM, dan nomor induk siswa.</p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('admin.students.export', request()->query()) }}" class="btn btn-outline-success btn-sm rounded-pill px-3 py-2 shadow-2xs fw-semibold d-inline-flex align-items-center gap-1.5">
                <i class="bi bi-file-earmark-excel"></i>
                <span>Export Excel</span>
            </a>
            <button type="button" class="btn btn-azhar btn-sm rounded-pill px-3 py-2 shadow-2xs fw-semibold d-inline-flex align-items-center gap-1.5 text-white" data-bs-toggle="modal" data-bs-target="#modalImportPorsis">
                <i class="bi bi-upload"></i>
                <span>Import Excel PORSIS</span>
            </button>
            <form method="POST" action="{{ route('admin.students.sync') }}" onsubmit="return confirm('Jalankan sinkronisasi seluruh pendaftar PORMIN dengan status DITERIMA ke tabel PORSIS?');">
                @csrf
                <button type="submit" class="btn btn-outline-azhar btn-sm rounded-pill px-3 py-2 shadow-2xs fw-semibold d-inline-flex align-items-center gap-1.5" title="Sinkronkan data yang berstatus Diterima di PORMIN">
                    <i class="bi bi-arrow-repeat"></i>
                    <span>Sinkronkan Diterima</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Alert Sukses & Error Import -->
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-4 shadow-sm p-3 mb-0 d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill fs-5 text-success"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('import_errors') && count(session('import_errors')) > 0)
        <div class="alert alert-warning border-0 rounded-4 shadow-sm p-3 mb-0 small">
            <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Catatan Baris yang Dilewati:</div>
            <ul class="mb-0 ps-3">
                @foreach(array_slice(session('import_errors'), 0, 10) as $err)
                    <li>{{ $err }}</li>
                @endforeach
                @if(count(session('import_errors')) > 10)
                    <li>...dan {{ count(session('import_errors')) - 10 }} baris lainnya.</li>
                @endif
            </ul>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-4 shadow-sm p-3 mb-0 small">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Kartu Statistik PORSIS -->
    <div class="row g-2 g-md-3">
        <div class="col-6 col-md-3 col-xl">
            <div class="card border-0 rounded-4 shadow-2xs p-3 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-secondary small fw-medium">Total Siswa PORSIS</span>
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-purple" style="width: 28px; height: 28px; background: #F3E8FF;">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                </div>
                <div class="h3 fw-bold text-dark mb-0">{{ $stats['total'] }}</div>
                <div class="text-muted" style="font-size: 0.72rem;">Siswa terdaftar resmi</div>
            </div>
        </div>

        <div class="col-6 col-md-3 col-xl">
            <div class="card border-0 rounded-4 shadow-2xs p-3 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-secondary small fw-medium">Biodata Lengkap</span>
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-success" style="width: 28px; height: 28px; background: #DCFCE7;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
                <div class="h3 fw-bold text-success mb-0">{{ $stats['lengkap'] }}</div>
                <div class="text-muted" style="font-size: 0.72rem;">Sudah diisi OTM</div>
            </div>
        </div>

        <div class="col-6 col-md-3 col-xl">
            <div class="card border-0 rounded-4 shadow-2xs p-3 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-secondary small fw-medium">Belum Lengkap</span>
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-warning" style="width: 28px; height: 28px; background: #FEF3C7;">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                </div>
                <div class="h3 fw-bold text-warning mb-0">{{ $stats['belum_lengkap'] }}</div>
                <div class="text-muted" style="font-size: 0.72rem;">Menunggu data lanjutan</div>
            </div>
        </div>

        <div class="col-6 col-md-3 col-xl">
            <div class="card border-0 rounded-4 shadow-2xs p-3 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-secondary small fw-medium">Kampus Sudirman</span>
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-primary" style="width: 28px; height: 28px; background: #DBEAFE;">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
                <div class="h3 fw-bold text-dark mb-0">{{ $stats['sudirman'] }}</div>
                <div class="text-muted" style="font-size: 0.72rem;">Kampus Utama KM. 3</div>
            </div>
        </div>

        <div class="col-6 col-md-3 col-xl">
            <div class="card border-0 rounded-4 shadow-2xs p-3 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-secondary small fw-medium">Kampus Sukarela</span>
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-info" style="width: 28px; height: 28px; background: #E0E7FF;">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                </div>
                <div class="h3 fw-bold text-dark mb-0">{{ $stats['sukarela'] }}</div>
                <div class="text-muted" style="font-size: 0.72rem;">Kampus Sukarela KM. 7</div>
            </div>
        </div>
    </div>

    <!-- Toolbar Filter & Pencarian -->
    <div class="card border-0 rounded-4 shadow-2xs p-3 bg-white">
        <form method="GET" action="{{ route('admin.students.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari Nama / NIS / NIK..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-6 col-md-2">
                <select name="academic_year_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Tahun Ajaran</option>
                    @foreach($academicYears as $y)
                        <option value="{{ $y->id }}" {{ request('academic_year_id') == $y->id ? 'selected' : '' }}>TA {{ $y->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <select name="grade_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Grade</option>
                    @foreach($grades as $g)
                        <option value="{{ $g->id }}" {{ request('grade_id') == $g->id ? 'selected' : '' }}>{{ $g->code }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <select name="campus_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Kampus</option>
                    @foreach($campuses as $c)
                        <option value="{{ $c->id }}" {{ request('campus_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <select name="completion_status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Kelengkapan</option>
                    <option value="Lengkap" {{ request('completion_status') === 'Lengkap' ? 'selected' : '' }}>Lengkap</option>
                    <option value="Belum Lengkap" {{ request('completion_status') === 'Belum Lengkap' ? 'selected' : '' }}>Belum Lengkap</option>
                </select>
            </div>

            <div class="col-12 col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-azhar w-100 rounded-pill">Filter</button>
                @if(request()->hasAny(['search', 'academic_year_id', 'grade_id', 'campus_id', 'completion_status']))
                    <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-light border rounded-pill" title="Reset Filter"><i class="bi bi-x"></i></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Data Siswa PORSIS -->
    <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                <thead class="table-light">
                    <tr style="font-size: 0.78rem; text-transform: uppercase; color: #475569; letter-spacing: 0.03em;">
                        <th class="ps-3 py-3" style="width: 50px;">Foto</th>
                        <th class="py-3">No. Induk (NIS)</th>
                        <th class="py-3">Nama Lengkap Murid</th>
                        <th class="py-3">Grade & Kampus</th>
                        <th class="py-3">Status Kelengkapan</th>
                        <th class="py-3">Status Murid</th>
                        <th class="py-3 pe-3 text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $st)
                        <tr>
                            <td class="ps-3 py-2.5">
                                <div class="rounded-circle border overflow-hidden bg-light d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                    @if($st->photo)
                                        <img src="{{ asset('storage/' . $st->photo) }}" alt="" class="w-100 h-100 object-fit-cover">
                                    @else
                                        <i class="bi bi-person text-secondary fs-6"></i>
                                    @endif
                                </div>
                            </td>
                            <td class="py-2.5">
                                <span class="fw-bold font-monospace text-dark" style="font-size: 0.82rem;">{{ $st->student_number ?? '-' }}</span>
                                @if($st->registration)
                                    <div class="text-muted" style="font-size: 0.7rem;">Ref: {{ $st->registration->registration_number }}</div>
                                @endif
                            </td>
                            <td class="py-2.5">
                                <a href="{{ route('admin.students.show', $st->id) }}" class="fw-bold text-dark text-decoration-none hover-purple d-block">
                                    {{ $st->full_name }}
                                </a>
                                <div class="text-muted d-flex align-items-center gap-1.5" style="font-size: 0.74rem;">
                                    <span>NIK: {{ $st->nik ?: '-' }}</span>
                                    <span>•</span>
                                    <span>{{ $st->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                </div>
                            </td>
                            <td class="py-2.5">
                                <span class="badge bg-light text-dark border px-2 py-0.5">{{ $st->grade?->code ?? '-' }}</span>
                                <div class="text-muted small mt-0.5" style="font-size: 0.74rem;">{{ $st->campus?->name ?? '-' }} (TA {{ $st->academicYear?->name }})</div>
                            </td>
                            <td class="py-2.5">
                                <span class="badge {{ $st->data_completion_status === 'Lengkap' ? 'bg-success' : 'bg-warning text-dark' }} px-2 py-0.5" style="font-size: 0.72rem;">
                                    {{ $st->data_completion_status }} ({{ $st->completion_percentage }}%)
                                </span>
                            </td>
                            <td class="py-2.5">
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5" style="font-size: 0.72rem;">
                                    {{ $st->status }}
                                </span>
                            </td>
                            <td class="py-2.5 pe-3 text-end">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('admin.students.show', $st->id) }}" class="btn btn-sm btn-light border rounded-pill px-2.5" title="Lihat Detail Biodata (Foto 2)">
                                        <i class="bi bi-eye text-primary"></i>
                                    </a>
                                    <a href="{{ route('admin.students.edit', $st->id) }}" class="btn btn-sm btn-light border rounded-pill px-2.5" title="Edit Biodata">
                                        <i class="bi bi-pencil text-secondary"></i>
                                    </a>
                                    <a href="{{ route('admin.students.print', $st->id) }}" target="_blank" class="btn btn-sm btn-light border rounded-pill px-2.5" title="Cetak Lembar Biodata">
                                        <i class="bi bi-printer text-dark"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="py-3">
                                    <i class="bi bi-mortarboard text-secondary" style="font-size: 3rem;"></i>
                                    <h6 class="fw-bold mt-2 text-dark">Belum Ada Data Murid PORSIS</h6>
                                    <p class="small text-muted mb-3">
                                        Data murid PORSIS akan otomatis tersinkronisasi ketika status pendaftaran di PORMIN dinyatakan <strong>Diterima</strong>.
                                    </p>
                                    <form method="POST" action="{{ route('admin.students.sync') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-azhar btn-sm rounded-pill px-4">
                                            <i class="bi bi-arrow-repeat me-1"></i> Sinkronkan Pendaftar Diterima
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($students->hasPages())
            <div class="p-3 border-top d-flex justify-content-between align-items-center">
                <span class="small text-muted">Menampilkan {{ $students->firstItem() }} - {{ $students->lastItem() }} dari {{ $students->total() }} murid</span>
                {{ $students->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Import Excel PORSIS -->
<div class="modal fade" id="modalImportPorsis" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('admin.students.import') }}" enctype="multipart/form-data" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <div class="modal-header border-bottom p-3 px-4" style="background:#FAF7FC;">
                <h5 class="modal-title fw-bold text-dark mb-0"><i class="bi bi-file-earmark-excel text-success me-2"></i>Import Excel Data PORSIS</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="small text-secondary mb-3">
                    Gunakan fitur ini untuk memasukkan data murid aktif saat ini (semua grade) ke database PORSIS. Jika kolom <code>nis</code> dikosongkan, sistem akan otomatis membuatkan NIS sesuai format masing-masing grade.
                </p>
                <div class="mb-3">
                    <a href="{{ route('admin.students.import.template') }}" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                        <i class="bi bi-download me-1"></i> Unduh Template Excel (.xlsx)
                    </a>
                </div>
                <div>
                    <label class="form-label fw-semibold small">Pilih File Excel (.xlsx / .xls / .csv) <span class="text-danger">*</span></label>
                    <input type="file" name="excel_file" class="form-control" accept=".xlsx,.xls,.csv" required>
                </div>
            </div>
            <div class="modal-footer border-top p-3 px-4 bg-light">
                <button type="button" class="btn btn-light border rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-azhar rounded-pill px-4 text-white fw-semibold">
                    <i class="bi bi-upload me-1"></i> Mulai Import
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
