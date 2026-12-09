@extends('layouts.admin')
@section('title', 'Rekap Pembayaran')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="section-title mb-1">Rekap Pembayaran</h1>
        <p class="text-muted small mb-0">
            Tahap 1: <strong>Uang Pendaftaran (Cash Rp 300.000)</strong> • Tahap 2: <strong>Daftar Ulang (Transfer Bank)</strong>
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if(auth()->user()->isSuperAdmin())
            <button type="button" class="btn btn-outline-primary rounded-pill px-3 fw-semibold btn-sm py-2" data-bs-toggle="modal" data-bs-target="#reregConfigModal" data-testid="btn-open-rereg-configs">
                <i class="bi bi-bank me-1"></i> Rekening &amp; Nominal DU
            </button>
        @endif
        <a href="{{ route('admin.payments.export', request()->query()) }}" class="btn btn-success rounded-pill px-3 fw-semibold btn-sm py-2" data-testid="btn-export-payments">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel (.xlsx)
        </a>
    </div>
</div>

{{-- Kartu Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card border-0 rounded-4 shadow-sm p-3 bg-white h-100" style="border: 1px solid #ECE7F5 !important;">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="small text-muted fw-semibold">Total Pendaftar</span>
                <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;background:#F3F4F6;color:#374151;">
                    <i class="bi bi-people-fill"></i>
                </span>
            </div>
            <div class="fs-4 fw-bold text-dark" data-testid="summary-total">{{ number_format($summary['total_count']) }}</div>
            <div class="small text-muted mt-1">{{ number_format($summary['paid_count']) }} lunas daftar • {{ number_format($summary['rereg_paid_count']) }} lunas DU</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 rounded-4 shadow-sm p-3 bg-white h-100" style="border: 1px solid #ECE7F5 !important;">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="small text-success fw-semibold">Tahap 1: Pendaftaran</span>
                <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;background:#DCFCE7;color:#15803D;">
                    <i class="bi bi-cash-stack"></i>
                </span>
            </div>
            <div class="fs-4 fw-bold text-success" data-testid="summary-collected">Rp {{ number_format($summary['total_collected'], 0, ',', '.') }}</div>
            <div class="small text-muted mt-1">{{ number_format($summary['paid_count']) }} lunas • {{ number_format($summary['unpaid_count']) }} belum bayar</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 rounded-4 shadow-sm p-3 bg-white h-100" style="border: 1px solid #ECE7F5 !important;">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="small text-primary fw-semibold">Tahap 2: Daftar Ulang</span>
                <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;background:#DBEAFE;color:#1D4ED8;">
                    <i class="bi bi-bank2"></i>
                </span>
            </div>
            <div class="fs-4 fw-bold text-primary" data-testid="summary-rereg-collected">Rp {{ number_format($summary['rereg_collected'], 0, ',', '.') }}</div>
            <div class="small text-muted mt-1">{{ number_format($summary['rereg_paid_count']) }} siswa sudah daftar ulang</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 rounded-4 shadow-sm p-3 h-100" style="background:linear-gradient(135deg,#FAF5FF 0%,#FFFFFF 100%); border: 1px solid #E9D8FD !important;">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="small fw-semibold" style="color:#6B2D8C;">Grand Total Pemasukan</span>
                <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;background:#F3E8FF;color:#6B2D8C;">
                    <i class="bi bi-wallet2"></i>
                </span>
            </div>
            <div class="fs-4 fw-bold" style="color:#4C1D95;" data-testid="summary-grand-total">Rp {{ number_format($summary['grand_total'], 0, ',', '.') }}</div>
            <div class="small text-muted mt-1">Gabungan Tahap 1 + Tahap 2</div>
        </div>
    </div>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.payments.index') }}" class="card border-0 rounded-4 shadow-sm p-3 mb-4 bg-white" style="border: 1px solid #ECE7F5 !important;">
    <div class="row g-2 align-items-end">
        <div class="col-12 col-md-4 col-lg-3">
            <label class="form-label small fw-semibold text-muted mb-1">Cari Pendaftar</label>
            <input type="text" name="search" class="form-control form-control-sm rounded-3" placeholder="No. daftar / nama / HP..." value="{{ request('search') }}">
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <label class="form-label small fw-semibold text-muted mb-1">Tahun Ajaran</label>
            <select name="academic_year_id" class="form-select form-select-sm rounded-3">
                <option value="">Semua Tahun</option>
                @foreach($filters['years'] as $y)
                    <option value="{{ $y->id }}" @selected(request('academic_year_id') == $y->id)>{{ $y->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <label class="form-label small fw-semibold text-muted mb-1">Grade</label>
            <select name="grade_id" class="form-select form-select-sm rounded-3">
                <option value="">Semua Grade</option>
                @foreach($filters['grades'] as $g)
                    <option value="{{ $g->id }}" @selected(request('grade_id') == $g->id)>{{ $g->code }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <label class="form-label small fw-semibold text-muted mb-1">Kampus</label>
            <select name="campus_id" class="form-select form-select-sm rounded-3">
                <option value="">Semua Kampus</option>
                @foreach($filters['campuses'] as $c)
                    <option value="{{ $c->id }}" @selected(request('campus_id') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <label class="form-label small fw-semibold text-muted mb-1">Status Pendaftaran (Tahap 1)</label>
            <select name="payment_status" class="form-select form-select-sm rounded-3">
                <option value="">Semua Status</option>
                <option value="Lunas" @selected(request('payment_status') === 'Lunas')>Lunas</option>
                <option value="Belum Bayar" @selected(request('payment_status') === 'Belum Bayar')>Belum Bayar</option>
            </select>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <label class="form-label small fw-semibold text-muted mb-1">Status Daftar Ulang (Tahap 2)</label>
            <select name="rereg_payment_status" class="form-select form-select-sm rounded-3">
                <option value="">Semua Status</option>
                <option value="Lunas" @selected(request('rereg_payment_status') === 'Lunas')>Lunas</option>
                <option value="Belum Bayar" @selected(request('rereg_payment_status') === 'Belum Bayar')>Belum Bayar</option>
            </select>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <label class="form-label small fw-semibold text-muted mb-1">Tanggal Bayar Dari</label>
            <input type="date" name="date_from" class="form-control form-control-sm rounded-3" value="{{ request('date_from') }}">
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <label class="form-label small fw-semibold text-muted mb-1">Tanggal Bayar Sampai</label>
            <input type="date" name="date_to" class="form-control form-control-sm rounded-3" value="{{ request('date_to') }}">
        </div>
        <div class="col-12 col-lg-3 d-flex gap-2 justify-content-lg-end">
            @if(request()->anyFilled(['search', 'academic_year_id', 'grade_id', 'campus_id', 'payment_status', 'rereg_payment_status', 'date_from', 'date_to']))
                <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-secondary rounded-3 px-3">
                    Reset
                </a>
            @endif
            <button type="submit" class="btn btn-sm btn-azhar text-white fw-semibold rounded-3 px-4 flex-grow-1 flex-lg-grow-0">
                <i class="bi bi-funnel-fill me-1"></i> Terapkan
            </button>
        </div>
    </div>
</form>

{{-- Tabel Rekap --}}
<div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden" style="border: 1px solid #ECE7F5 !important;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#FAF7FC;">
                <tr class="text-muted small text-uppercase" style="letter-spacing:0.03em;font-size:0.74rem;">
                    <th class="ps-3 py-3 text-nowrap">No.</th>
                    <th class="py-3">Pendaftar</th>
                    <th class="py-3 text-nowrap">Jenjang &amp; Kampus</th>
                    <th class="py-3 text-nowrap">Tahap 1 (Cash)</th>
                    <th class="py-3 text-nowrap">Tahap 2 (Daftar Ulang)</th>
                    <th class="text-end pe-3 py-3 text-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registrations as $i => $r)
                    @php
                        $palette = ['#EDE9FE:#5B21B6', '#DBEAFE:#1D4ED8', '#DCFCE7:#15803D', '#FEF3C7:#B45309', '#FCE7F3:#BE185D'];
                        [$avBg, $avFg] = explode(':', $palette[$r->id % count($palette)]);
                    @endphp
                    <tr>
                        <td class="ps-3 text-muted small">{{ $registrations->firstItem() + $i }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width:36px;height:36px;background:{{ $avBg }};color:{{ $avFg }};font-size:0.85rem;">
                                    {{ strtoupper(substr($r->full_name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="fw-bold text-dark text-truncate" style="max-width:240px;">{{ $r->full_name }}</div>
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="small text-muted font-monospace" style="font-size:0.75rem;">{{ $r->registration_number }}</span>
                                        <span class="badge bg-light text-secondary border fw-normal" style="font-size:0.68rem;">{{ $r->status }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border fw-semibold">{{ $r->grade->code ?? '-' }}</span>
                            <div class="small text-muted mt-1" style="font-size:0.76rem;">
                                {{ $r->campus->name ?? '-' }} • {{ $r->academicYear->name ?? '-' }}
                            </div>
                        </td>
                        <td class="text-nowrap">
                            @if($r->payment_status === 'Lunas')
                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                    <i class="bi bi-check-circle-fill me-1"></i>Lunas • Rp {{ number_format($r->payment_amount ?: 300000, 0, ',', '.') }}
                                </span>
                                <div class="small text-muted mt-1" style="font-size:0.74rem;">{{ $r->paid_at?->format('d M Y') }} • {{ $r->paidByUser->name ?? '-' }}</div>
                            @else
                                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
                                    Belum Bayar (Rp 300rb)
                                </span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            @if($r->rereg_payment_status === 'Lunas')
                                <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                    <i class="bi bi-check-circle-fill me-1"></i>Lunas • Rp {{ number_format($r->rereg_payment_amount ?? 0, 0, ',', '.') }}
                                </span>
                                <div class="small text-muted mt-1" style="font-size:0.74rem;">
                                    {{ $r->rereg_bank_name ?: 'Transfer' }} • {{ $r->rereg_paid_at?->format('d M Y') }}
                                </div>
                            @else
                                <span class="badge rounded-pill bg-light text-secondary border px-2 py-1">
                                    Belum Daftar Ulang
                                </span>
                            @endif
                        </td>
                        <td class="text-end pe-3 text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                @if($r->payment_status !== 'Lunas')
                                    <form method="POST" action="{{ route('admin.registrations.payment', $r) }}" class="m-0">
                                        @csrf
                                        <input type="hidden" name="action" value="mark_paid">
                                        <input type="hidden" name="payment_amount" value="300000">
                                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 text-nowrap" style="font-size:0.78rem;" title="Tandai Lunas Cash Rp 300.000" data-testid="row-mark-paid-{{ $r->id }}">
                                            <i class="bi bi-check2 me-1"></i>Lunas Cash
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.registrations.show', $r) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 text-nowrap" style="font-size:0.78rem;">
                                    Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2 opacity-50"></i>
                            Belum ada data pendaftar yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($registrations->hasPages())
        <div class="p-3 border-top bg-light">
            {{ $registrations->links() }}
        </div>
    @endif
</div>

@if(auth()->user()->isSuperAdmin())
{{-- Modal Pengaturan Rekening & Nominal Daftar Ulang per Grade/Kampus --}}
<div class="modal fade" id="reregConfigModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-bottom px-4 py-3" style="background:#FAF7FC;">
                <div>
                    <h5 class="modal-title fw-bold text-dark mb-0"><i class="bi bi-bank text-primary me-2"></i>Pengaturan Rekening &amp; Nominal Daftar Ulang</h5>
                    <small class="text-muted">Atur rekening tujuan dan nominal acuan per Grade / Kampus (otomatis terisi saat admin verifikasi).</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST" action="{{ route('admin.payments.configs.save') }}" class="row g-2 p-3 rounded-3 border bg-light mb-4">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label small fw-bold mb-1">Grade (Opsional)</label>
                        <select name="grade_id" class="form-select form-select-sm">
                            <option value="">Semua Grade</option>
                            @foreach($filters['grades'] as $g)
                                <option value="{{ $g->id }}">{{ $g->code }} — {{ $g->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold mb-1">Kampus (Opsional)</label>
                        <select name="campus_id" class="form-select form-select-sm">
                            <option value="">Semua Kampus</option>
                            @foreach($filters['campuses'] as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">Nama Bank *</label>
                        <input type="text" name="bank_name" class="form-control form-control-sm" placeholder="Mis. Bank Syariah Indonesia" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">No. Rekening *</label>
                        <input type="text" name="account_number" class="form-control form-control-sm" placeholder="Mis. 7123456789" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">Atas Nama *</label>
                        <input type="text" name="account_holder" class="form-control form-control-sm" placeholder="Yayasan Al-Azhar Cairo" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold mb-1">Nominal Daftar Ulang (Rp) *</label>
                        <input type="number" name="amount" class="form-control form-control-sm" min="0" placeholder="Mis. 15000000" required>
                    </div>
                    <div class="col-md-6 d-flex align-items-end justify-content-end">
                        <button type="submit" class="btn btn-sm btn-azhar text-white rounded-pill px-4 fw-semibold" data-testid="btn-save-rereg-config">
                            <i class="bi bi-plus-circle me-1"></i> Simpan Konfigurasi
                        </button>
                    </div>
                </form>

                <h6 class="fw-bold text-dark mb-2">Daftar Konfigurasi Aktif</h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Grade</th>
                                <th>Kampus</th>
                                <th>Rekening</th>
                                <th>Nominal</th>
                                <th class="text-end">Hapus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reregConfigs as $cfg)
                                <tr>
                                    <td>{{ $cfg->grade->code ?? 'Semua Grade' }}</td>
                                    <td>{{ $cfg->campus->name ?? 'Semua Kampus' }}</td>
                                    <td class="small">
                                        <strong>{{ $cfg->bank_name }}</strong><br>
                                        <span class="font-monospace">{{ $cfg->account_number }}</span> ({{ $cfg->account_holder }})
                                    </td>
                                    <td class="fw-semibold text-primary">Rp {{ number_format($cfg->amount, 0, ',', '.') }}</td>
                                    <td class="text-end">
                                        <form method="POST" action="{{ route('admin.payments.configs.destroy', $cfg) }}" class="m-0" onsubmit="return confirm('Hapus konfigurasi ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3 small">Belum ada pengaturan rekening Daftar Ulang.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
