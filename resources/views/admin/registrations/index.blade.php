@extends('layouts.admin')
@section('title', 'Data Pendaftaran')
@section('content')
    <div class="d-flex flex-column gap-3 pb-4">

        <!-- Header & Action Buttons -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h1 class="section-title mb-0">Data Pendaftaran</h1>
                <small class="text-muted">Total <strong>{{ number_format($registrations->total()) }}</strong> calon murid
                    terdaftar</small>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-sm btn-outline-success rounded-pill px-3 py-2 bg-white shadow-2xs fw-semibold"
                    href="{{ route('admin.registrations.export', request()->query()) }}" data-testid="btn-export">
                    <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
                </a>
                <a class="btn btn-sm btn-azhar rounded-pill px-3 py-2 shadow-xs fw-semibold text-white"
                    href="{{ route('admin.registrations.create') }}" data-testid="btn-create">
                    <i class="bi bi-plus-circle me-1"></i>Input Baru
                </a>
            </div>
        </div>

        <!-- Alert Feedback -->
        @if(session('success'))
            <div class="alert alert-success border-0 rounded-4 shadow-sm p-3 mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0 rounded-4 shadow-sm p-3 mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                <span>{{ session('error') }}</span>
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

        <!-- Filter Bar -->
        <form class="p-3 bg-white rounded-4 shadow-sm border" style="border-color: #ECE7F5 !important;">
            <div class="row g-2 align-items-center">
                @php $hasMultiGrades = count($filters['grades']) > 1; @endphp
                <div class="{{ $hasMultiGrades ? 'col-md-3' : 'col-md-5' }}">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input name="search" value="{{ request('search') }}" class="form-control border-start-0 py-2"
                            placeholder="Cari nomor / nama / NISN / HP..." data-testid="filter-search">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <select name="academic_year_id" class="form-select form-select-sm py-2">
                        <option value="">Semua Tahun</option>
                        @foreach($filters['years'] as $y)
                            <option value="{{ $y->id }}" @selected(request('academic_year_id') == $y->id)>{{ $y->name }}</option>
                        @endforeach
                    </select>
                </div>
                @if($hasMultiGrades)
                    <div class="col-6 col-md-2">
                        <select name="grade_id" class="form-select form-select-sm py-2">
                            <option value="">Semua Grade</option>
                            @foreach($filters['grades'] as $g)
                                <option value="{{ $g->id }}" @selected(request('grade_id') == $g->id)>{{ $g->code }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-6 col-md-2">
                    <select name="campus_id" class="form-select form-select-sm py-2">
                        <option value="">Semua Kampus</option>
                        @foreach($filters['campuses'] as $c)
                            <option value="{{ $c->id }}" @selected(request('campus_id') == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="status" class="form-select form-select-sm py-2">
                        <option value="">Semua Status</option>
                        @foreach($filters['statuses'] as $s)
                            <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-1 d-flex gap-1">
                    <button class="btn btn-sm btn-azhar w-100 py-2 rounded-3" title="Terapkan Filter"><i
                            class="bi bi-funnel-fill"></i></button>
                    @if(request()->hasAny(['search', 'academic_year_id', 'grade_id', 'campus_id', 'status', 'administrative_status', 'observation_eligibility']))
                        <a href="{{ route('admin.registrations.index') }}"
                            class="btn btn-sm btn-outline-secondary py-2 rounded-3" title="Reset Filter"><i
                                class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Tabel Data Pendaftaran (Rapi & Modern) -->
        <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden"
            style="border: 1px solid #ECE7F5 !important;">
            <div class="table-responsive">
                <table class="table table-hover table-vcenter align-middle mb-0" style="font-size: 0.86rem;">
                    <thead class="table-light">
                        <tr class="text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em; color: #64748B;">
                            <th class="ps-3 py-3" style="width: 52px;">No.</th>
                            <th class="py-3">Pendaftaran &amp; Kampus</th>
                            <th class="py-3">Calon Murid</th>
                            <th class="py-3">Grade</th>
                            <th class="py-3">Tahun</th>
                            <th class="py-3">Status</th>
                            <th class="pe-3 py-3 text-end" style="min-width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $i => $r)
                            @php
                                $initial = strtoupper(mb_substr(trim((string) $r->full_name), 0, 1)) ?: 'A';
                                $gColor = \App\Models\Grade::colorFor($r->grade?->code);
                                $editPayload = [
                                    'id' => $r->id,
                                    'update_url' => route('admin.registrations.update', $r->id),
                                    'registration_number' => $r->registration_number,
                                    'grade_code' => $r->grade?->code ?? '-',
                                    'academic_year' => $r->academicYear?->name ?? '-',
                                    'campus_name' => $r->campus?->name ?? '-',
                                    'birth_date_label' => $r->birth_date?->translatedFormat('d F Y') ?? '-',
                                    'status' => $r->status,
                                    'full_name' => $r->full_name,
                                    'nickname' => $r->nickname,
                                    'gender' => $r->gender,
                                    'nisn' => $r->nisn,
                                    'birth_place' => $r->birth_place,
                                    'family_status' => $r->family_status ?: 'Anak Kandung',
                                    'child_order' => $r->child_order ?: 1,
                                    'previous_school' => $r->previous_school,
                                    'address' => $r->address,
                                    'phone' => $r->phone,
                                    'father_name' => $r->father_name,
                                    'father_job' => $r->father_job,
                                    'father_phone' => $r->father_phone,
                                    'mother_name' => $r->mother_name,
                                    'mother_job' => $r->mother_job,
                                    'mother_phone' => $r->mother_phone,
                                    'grandfather_name' => $r->grandfather_name,
                                ];
                            @endphp
                            <tr>
                                <td class="ps-3 text-muted fw-semibold">{{ $registrations->firstItem() + $i }}</td>
                                <td>
                                    <div class="fw-bold text-dark font-monospace" style="font-size: 0.84rem;">
                                        {{ $r->registration_number }}</div>
                                    <div class="text-muted text-truncate" style="font-size: 0.72rem; max-width: 190px;"
                                        title="{{ $r->campus?->name }}">
                                        <i class="bi bi-geo-alt me-1 text-purple"></i>{{ $r->campus?->name ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                            style="width: 34px; height: 34px; background: {{ $gColor['bg'] }}; color: {{ $gColor['text'] }}; font-size: 0.8rem;">
                                            {{ $initial }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark lh-sm">
                                                <a href="{{ route('admin.registrations.show', $r) }}"
                                                    class="text-dark text-decoration-none hover-purple">
                                                    {{ $r->full_name }}
                                                </a>
                                                @if($r->is_alumni)
                                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle ms-1"
                                                        style="font-size: 0.66rem;" title="Pendaftar Jalur Alumni">
                                                        Alumni
                                                    </span>
                                                @endif
                                                @if($r->age_validation_status === 'Belum Cukup Umur')
                                                    <span class="badge bg-warning text-dark border border-warning-subtle ms-1"
                                                        style="font-size: 0.66rem;" title="Perhatian: Belum Cukup Umur">
                                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>Belum Cukup Umur
                                                    </span>
                                                @endif
                                            </div>
                                            <small class="text-muted" style="font-size: 0.72rem;">
                                                Lahir: {{ $r->birth_date?->format('d M Y') }} • HP: {{ $r->phone ?: '-' }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td><x-grade-badge :grade="$r->grade" /></td>
                                <td class="text-secondary fw-medium" style="font-size: 0.82rem;">{{ $r->academicYear->name }}
                                </td>
                                <td>
                                    <span
                                        class="status-pill status-{{ \Illuminate\Support\Str::slug($r->status) }}">{{ $r->status }}</span>
                                </td>
                                <td class="pe-3 text-end">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="{{ route('admin.registrations.show', $r) }}"
                                            class="btn btn-sm btn-light border rounded-pill px-2 py-1"
                                            title="Detail & Proses Seleksi" data-testid="row-detail-{{ $r->id }}">
                                            <i class="bi bi-eye text-primary"></i>
                                        </a>
                                        <button type="button"
                                            class="btn btn-sm btn-light border rounded-pill px-2 py-1 btn-edit-reg"
                                            title="Edit Data Aman" data-reg='@json($editPayload)'
                                            data-testid="row-edit-{{ $r->id }}">
                                            <i class="bi bi-pencil-square text-purple"></i>
                                        </button>
                                        <a href="{{ route('admin.registrations.pdf', $r->id) }}"
                                            class="btn btn-sm btn-light border rounded-pill px-2 py-1" title="Cetak Bukti PDF"
                                            target="_blank">
                                            <i class="bi bi-file-pdf text-success"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.registrations.destroy', $r) }}"
                                            class="d-inline"
                                            onsubmit="return confirm('Hapus data pendaftaran {{ addslashes($r->full_name) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-light border rounded-pill px-2 py-1"
                                                title="Hapus Data">
                                                <i class="bi bi-trash text-danger"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                                    Belum ada data pendaftaran yang sesuai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2 bg-light-subtle">
                <small class="text-muted">
                    @if($registrations->total() > 0)
                        Menampilkan {{ $registrations->firstItem() }}–{{ $registrations->lastItem() }} dari
                        {{ $registrations->total() }} data
                    @endif
                </small>
                {{ $registrations->links() }}
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- SHADCN-STYLE EDIT DIALOG POP-UP (DATA AMAN)                               -->
    <!-- ========================================================================= -->
    <div class="modal fade shadcn-dialog-backdrop" id="editRegistrationModal" tabindex="-1"
        aria-labelledby="editRegModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <form method="POST" action="" id="editRegistrationForm"
                class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
                @csrf
                @method('PUT')

                <!-- Dialog Header (Border-b bersih ala Shadcn Dialog) -->
                <div class="modal-header border-bottom px-4 py-3 bg-white">
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="modal-title fw-bold text-dark mb-0" id="editRegModalTitle" style="font-size: 1.05rem;">
                            Edit Data Pendaftaran
                        </h5>
                        <span class="badge rounded-pill font-monospace px-2 py-1" id="editModalRegNum"
                            style="background: #F3E8FF; color: #6B2D8C; border: 1px solid #E9D8FD; font-size: 0.74rem;">-</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Dialog Body -->
                <div class="modal-body p-0 bg-white">
                    <!-- Banner & Overlapping Initial Avatar (Adaptasi dari demo.tsx) -->
                    <div
                        style="height: 82px; background: linear-gradient(135deg, #2A0A3E 0%, #6B2D8C 60%, #9333EA 100%); position: relative;">
                        <div class="position-absolute bottom-0 end-0 p-3 d-none d-sm-flex align-items-center gap-2 text-white small"
                            style="opacity: 0.9;">
                            <span class="badge rounded-pill bg-white bg-opacity-25 px-2 py-1" id="editModalMeta">-</span>
                        </div>
                    </div>
                    <div class="px-4" style="margin-top: -34px; position: relative; z-index: 2;">
                        <div class="d-flex align-items-end justify-content-between flex-wrap gap-2">
                            <div class="rounded-circle border border-4 border-white shadow-sm d-flex align-items-center justify-content-center fw-bold text-white"
                                id="editModalAvatar"
                                style="width: 68px; height: 68px; background: #6B2D8C; font-size: 1.5rem;">
                                A
                            </div>
                            <div class="small text-muted pb-1">
                                <i class="bi bi-shield-lock text-purple me-1"></i>
                                Tgl Lahir (<strong id="editModalBirthDate" class="text-dark">-</strong>) &amp; Status
                                (<strong id="editModalStatus" class="text-dark">-</strong>) dikunci demi keamanan sistem.
                            </div>
                        </div>
                    </div>

                    <!-- Form Fields -->
                    <div class="px-4 pt-3 pb-4">
                        <div class="row g-3">
                            <!-- Nama Lengkap & Panggilan -->
                            <div class="col-sm-8">
                                <label class="form-label small fw-semibold text-dark mb-1" for="edit_full_name">Nama Lengkap
                                    Calon Murid <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" id="edit_full_name" class="form-control shadcn-input"
                                    required maxlength="191">
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label small fw-semibold text-dark mb-1" for="edit_nickname">Nama
                                    Panggilan</label>
                                <input type="text" name="nickname" id="edit_nickname" class="form-control shadcn-input"
                                    maxlength="60">
                            </div>

                            <!-- Jenis Kelamin, NISN, Tempat Lahir -->
                            <div class="col-sm-4">
                                <label class="form-label small fw-semibold text-dark mb-1" for="edit_gender">Jenis Kelamin
                                    <span class="text-danger">*</span></label>
                                <select name="gender" id="edit_gender" class="form-select shadcn-input" required>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label small fw-semibold text-dark mb-1" for="edit_nisn">NISN</label>
                                <input type="text" name="nisn" id="edit_nisn"
                                    class="form-control shadcn-input font-monospace" maxlength="30" placeholder="Opsional">
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label small fw-semibold text-dark mb-1" for="edit_birth_place">Tempat
                                    Lahir <span class="text-danger">*</span></label>
                                <input type="text" name="birth_place" id="edit_birth_place"
                                    class="form-control shadcn-input" required maxlength="100">
                            </div>

                            <!-- Status Keluarga, Anak Ke, Asal Sekolah -->
                            <div class="col-sm-4">
                                <label class="form-label small fw-semibold text-dark mb-1" for="edit_family_status">Status
                                    Keluarga <span class="text-danger">*</span></label>
                                <select name="family_status" id="edit_family_status" class="form-select shadcn-input"
                                    required>
                                    <option value="Anak Kandung">Anak Kandung</option>
                                    <option value="Anak Angkat">Anak Angkat</option>
                                    <option value="Anak Tiri">Anak Tiri</option>
                                </select>
                            </div>
                            <div class="col-sm-2">
                                <label class="form-label small fw-semibold text-dark mb-1" for="edit_child_order">Anak Ke
                                    <span class="text-danger">*</span></label>
                                <input type="number" name="child_order" id="edit_child_order"
                                    class="form-control shadcn-input" required min="1" max="20">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label small fw-semibold text-dark mb-1" for="edit_previous_school">Asal
                                    Sekolah Sebelumnya</label>
                                <input type="text" name="previous_school" id="edit_previous_school"
                                    class="form-control shadcn-input" maxlength="191"
                                    placeholder="Contoh: TK Islam Al-Azhar">
                            </div>

                            <!-- Kontak Utama & Nama Kakek -->
                            <div class="col-sm-6">
                                <label class="form-label small fw-semibold text-dark mb-1" for="edit_phone">No. HP /
                                    WhatsApp Utama <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted small"><i
                                            class="bi bi-whatsapp text-success"></i></span>
                                    <input type="text" name="phone" id="edit_phone" class="form-control shadcn-input"
                                        required maxlength="50">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label small fw-semibold text-dark mb-1" for="edit_grandfather_name">Nama
                                    Kakek (dari Ayah)</label>
                                <input type="text" name="grandfather_name" id="edit_grandfather_name"
                                    class="form-control shadcn-input" maxlength="191">
                            </div>

                            <!-- Alamat dengan Character Counter (seperti demo.tsx) -->
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-dark mb-1" for="edit_address">Alamat Tempat
                                    Tinggal <span class="text-danger">*</span></label>
                                <textarea name="address" id="edit_address" rows="2" class="form-control shadcn-input"
                                    required maxlength="500"></textarea>
                                <div class="text-end text-muted mt-1" style="font-size: 0.72rem;">
                                    <span id="editAddressRemaining" class="tabular-nums">500</span> karakter tersisa
                                </div>
                            </div>

                            <!-- Biodata Ayah & Ibu -->
                            <div class="col-12 pt-2 border-top">
                                <span class="badge bg-primary-subtle text-primary fw-bold mb-2">Data Ayah &amp; Ibu</span>
                                <div class="row g-2">
                                    <div class="col-sm-4">
                                        <label class="form-label small fw-semibold text-dark mb-1"
                                            for="edit_father_name">Nama Ayah <span class="text-danger">*</span></label>
                                        <input type="text" name="father_name" id="edit_father_name"
                                            class="form-control form-control-sm shadcn-input" required maxlength="191">
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="form-label small fw-semibold text-dark mb-1"
                                            for="edit_father_job">Pekerjaan Ayah</label>
                                        <input type="text" name="father_job" id="edit_father_job"
                                            class="form-control form-control-sm shadcn-input" maxlength="100">
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="form-label small fw-semibold text-dark mb-1"
                                            for="edit_father_phone">No. HP Ayah</label>
                                        <input type="text" name="father_phone" id="edit_father_phone"
                                            class="form-control form-control-sm shadcn-input" maxlength="50">
                                    </div>

                                    <div class="col-sm-4">
                                        <label class="form-label small fw-semibold text-dark mb-1"
                                            for="edit_mother_name">Nama Ibu <span class="text-danger">*</span></label>
                                        <input type="text" name="mother_name" id="edit_mother_name"
                                            class="form-control form-control-sm shadcn-input" required maxlength="191">
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="form-label small fw-semibold text-dark mb-1"
                                            for="edit_mother_job">Pekerjaan Ibu</label>
                                        <input type="text" name="mother_job" id="edit_mother_job"
                                            class="form-control form-control-sm shadcn-input" maxlength="100">
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="form-label small fw-semibold text-dark mb-1"
                                            for="edit_mother_phone">No. HP Ibu</label>
                                        <input type="text" name="mother_phone" id="edit_mother_phone"
                                            class="form-control form-control-sm shadcn-input" maxlength="50">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dialog Footer (Border-t ala Shadcn DialogFooter) -->
                <div class="modal-footer border-top px-4 py-3 bg-light">
                    <button type="button" class="btn btn-light border rounded-3 px-4 fw-semibold"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-azhar rounded-3 px-4 fw-semibold text-white"
                        data-testid="btn-save-edit-reg">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('head')
        <style>
            .text-purple {
                color: #6B2D8C !important;
            }

            .shadow-2xs {
                box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
            }

            .hover-purple:hover {
                color: #6B2D8C !important;
            }

            .shadcn-dialog-backdrop.show {
                backdrop-filter: blur(4px);
                background: rgba(15, 6, 23, 0.55);
            }

            .shadcn-input {
                border-radius: 0.5rem;
                border-color: #E2E8F0;
                font-size: 0.875rem;
                transition: border-color 0.15s ease, box-shadow 0.15s ease;
            }

            .shadcn-input:focus {
                border-color: #6B2D8C;
                box-shadow: 0 0 0 3px rgba(107, 45, 140, 0.15);
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalEl = document.getElementById('editRegistrationModal');
                const form = document.getElementById('editRegistrationForm');
                const addressInput = document.getElementById('edit_address');
                const addressRemaining = document.getElementById('editAddressRemaining');
                const fullNameInput = document.getElementById('edit_full_name');
                const avatarEl = document.getElementById('editModalAvatar');
                let editModalInstance = null;

                function updateAddressCounter() {
                    if (!addressInput || !addressRemaining) return;
                    const max = parseInt(addressInput.getAttribute('maxlength') || '500', 10);
                    addressRemaining.textContent = Math.max(0, max - addressInput.value.length);
                }

                if (addressInput) {
                    addressInput.addEventListener('input', updateAddressCounter);
                }

                if (fullNameInput && avatarEl) {
                    fullNameInput.addEventListener('input', function () {
                        const ch = this.value.trim().charAt(0).toUpperCase();
                        avatarEl.textContent = ch || 'A';
                    });
                }

                document.querySelectorAll('.btn-edit-reg').forEach(btn => {
                    btn.addEventListener('click', function () {
                        const data = JSON.parse(this.getAttribute('data-reg') || '{}');
                        if (!form || !modalEl) return;

                        form.action = data.update_url || '';
                        document.getElementById('editModalRegNum').textContent = data.registration_number || '-';
                        document.getElementById('editModalMeta').textContent = `${data.grade_code || '-'} · TA ${data.academic_year || '-'} · ${data.campus_name || '-'}`;
                        document.getElementById('editModalBirthDate').textContent = data.birth_date_label || '-';
                        document.getElementById('editModalStatus').textContent = data.status || '-';
                        avatarEl.textContent = (data.full_name || 'A').trim().charAt(0).toUpperCase() || 'A';

                        document.getElementById('edit_full_name').value = data.full_name || '';
                        document.getElementById('edit_nickname').value = data.nickname || '';
                        document.getElementById('edit_gender').value = data.gender || 'L';
                        document.getElementById('edit_nisn').value = data.nisn || '';
                        document.getElementById('edit_birth_place').value = data.birth_place || '';
                        document.getElementById('edit_family_status').value = data.family_status || 'Anak Kandung';
                        document.getElementById('edit_child_order').value = data.child_order || 1;
                        document.getElementById('edit_previous_school').value = data.previous_school || '';
                        document.getElementById('edit_address').value = data.address || '';
                        document.getElementById('edit_phone').value = data.phone || '';
                        document.getElementById('edit_father_name').value = data.father_name || '';
                        document.getElementById('edit_father_job').value = data.father_job || '';
                        document.getElementById('edit_father_phone').value = data.father_phone || '';
                        document.getElementById('edit_mother_name').value = data.mother_name || '';
                        document.getElementById('edit_mother_job').value = data.mother_job || '';
                        document.getElementById('edit_mother_phone').value = data.mother_phone || '';
                        document.getElementById('edit_grandfather_name').value = data.grandfather_name || '';

                        updateAddressCounter();

                        if (!editModalInstance && typeof bootstrap !== 'undefined') {
                            editModalInstance = new bootstrap.Modal(modalEl);
                        }
                        editModalInstance?.show();
                    });
                });
            });
        </script>
    @endpush
@endsection