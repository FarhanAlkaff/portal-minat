@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-column gap-4 pb-4">

    <!-- 1. Top Welcome Header Card (Soft Executive Lavender Gradient) -->
    <div class="card border-0 rounded-4 shadow-sm p-3 p-md-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, #FFFFFF 0%, #FAF5FF 65%, #F3E8FF 100%); border: 1.5px solid #E9D8FD !important;">
        <div style="position: absolute; top: -50px; right: -40px; width: 180px; height: 180px; background: radial-gradient(circle, rgba(147, 51, 234, 0.14) 0%, transparent 70%); border-radius: 50%; pointer-events: none;"></div>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                    <span class="badge rounded-pill px-2.5 py-1 fw-semibold" style="background: #F3E8FF; color: #6B2D8C; border: 1px solid #D8B4FE; font-size: 0.72rem;">
                        <i class="bi bi-stars me-1"></i>Portal Minat (PORMIN)
                    </span>
                    @if(!auth()->user()->isSuperAdmin())
                        <span class="badge rounded-pill px-2.5 py-1 bg-primary-subtle text-primary border border-primary-subtle fw-semibold" style="font-size: 0.72rem;">
                            <i class="bi bi-mortarboard-fill me-1"></i>Jenjang: {{ auth()->user()->assignedGradesLabel() }}
                        </span>
                    @endif
                </div>
                <h1 class="h3 fw-bold mb-1 text-dark" style="font-family: 'Arsenica Antiqua', Georgia, serif;">
                    Dashboard Manajemen PMB
                </h1>
                <p class="mb-0 text-secondary small">
                    Ringkasan pendaftar, validasi berkas, agenda observasi, dan capaian kuota kampus.
                </p>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.registrations.create') }}" class="btn btn-sm btn-azhar rounded-pill px-3.5 py-2 shadow-sm fw-semibold text-white" data-testid="btn-input-lama">
                    <i class="bi bi-person-plus-fill me-1"></i> Input Pendaftaran
                </a>
                <a href="{{ route('admin.registrations.index') }}" class="btn btn-sm btn-light border rounded-pill px-3 py-2 bg-white shadow-2xs fw-semibold text-dark">
                    <i class="bi bi-table me-1 text-purple"></i> Semua Data
                </a>
                <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-light border rounded-pill px-3 py-2 bg-white shadow-2xs fw-semibold text-dark">
                    <i class="bi bi-mortarboard-fill me-1 text-purple"></i> PORSIS
                </a>
            </div>
        </div>
    </div>

    <!-- 2. 4 Kartu KPI Inti (Berwarna Lembut, Informatif, & Interaktif) -->
    @php
        $totalAll = max((int) ($counts['total'] ?? 0), 1);
        $kpi = [
            [
                'title' => 'Total Pendaftar',
                'key' => 'total',
                'icon' => 'people-fill',
                'bg' => 'linear-gradient(135deg, #F3E8FF 0%, #E9D8FD 100%)',
                'color' => '#6B2D8C',
                'accent' => '#9333EA',
                'pill' => '100% Terdata',
                'url' => route('admin.registrations.index'),
                'desc' => 'Semua pendaftar masuk',
            ],
            [
                'title' => 'Perlu Validasi',
                'key' => 'menunggu',
                'icon' => 'hourglass-split',
                'bg' => 'linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%)',
                'color' => '#B45309',
                'accent' => '#F59E0B',
                'pill' => round((($counts['menunggu'] ?? 0) / $totalAll) * 100) . '% Antrean',
                'url' => route('admin.registrations.index', ['administrative_status' => 'Menunggu Validasi']),
                'desc' => 'Menunggu cek berkas',
            ],
            [
                'title' => 'Dipanggil Observasi',
                'key' => 'dipanggil',
                'icon' => 'calendar-event-fill',
                'bg' => 'linear-gradient(135deg, #DBEAFE 0%, #BFDBFE 100%)',
                'color' => '#1D4ED8',
                'accent' => '#3B82F6',
                'pill' => "Layak: {$counts['layak']}",
                'url' => route('admin.registrations.index', ['status' => 'Dipanggil Observasi']),
                'desc' => 'Jadwal observasi aktif',
            ],
            [
                'title' => 'Resmi Diterima',
                'key' => 'diterima',
                'icon' => 'patch-check-fill',
                'bg' => 'linear-gradient(135deg, #DCFCE7 0%, #BBF7D0 100%)',
                'color' => '#047857',
                'accent' => '#10B981',
                'pill' => round((($counts['diterima'] ?? 0) / $totalAll) * 100) . '% Lulus',
                'url' => route('admin.registrations.index', ['status' => 'Diterima']),
                'desc' => 'Masuk Portal Siswa',
            ],
        ];
    @endphp

    <div class="row g-3">
        @foreach($kpi as $item)
            <div class="col-6 col-lg-3">
                <a href="{{ $item['url'] }}" class="text-decoration-none">
                    <div class="card border-0 rounded-4 shadow-sm bg-white p-3 h-100 dash-kpi-card position-relative overflow-hidden" style="border: 1px solid #ECE7F5 !important; border-top: 3.5px solid {{ $item['accent'] }} !important;">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="rounded-3 d-flex align-items-center justify-content-center shadow-2xs" style="width: 42px; height: 42px; background: {{ $item['bg'] }}; color: {{ $item['color'] }}; font-size: 1.2rem;">
                                <i class="bi bi-{{ $item['icon'] }}"></i>
                            </div>
                            <span class="badge rounded-pill px-2 py-1 fw-semibold" style="background: #F8FAFC; color: {{ $item['color'] }}; border: 1px solid #E2E8F0; font-size: 0.68rem;">
                                {{ $item['pill'] }}
                            </span>
                        </div>
                        <div class="text-muted small fw-semibold">{{ $item['title'] }}</div>
                        <div class="d-flex align-items-baseline justify-content-between">
                            <div class="fw-bold text-dark my-1" style="font-size: 2rem; line-height: 1.1; font-family: 'Arsenica Antiqua', Georgia, serif;" data-testid="kpi-{{ $item['key'] }}">
                                {{ $counts[$item['key']] }}
                            </div>
                            <i class="bi bi-arrow-up-right text-muted dash-kpi-arrow"></i>
                        </div>
                        <div class="text-muted" style="font-size: 0.74rem;">{{ $item['desc'] }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <!-- 3. Konten Utama 2 Kolom Seimbang (8 : 4) -->
    <div class="row g-4 align-items-start">

        <!-- Kolom Kiri: Pendaftaran Terbaru & Target Kuota Kampus -->
        <div class="col-lg-8 d-flex flex-column gap-4">

            <!-- Pendaftaran Terbaru -->
            <div class="card border-0 rounded-4 shadow-sm bg-white p-3 p-md-4" style="border: 1px solid #ECE7F5 !important;">
                <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 32px; height: 32px; background: linear-gradient(135deg, #6B2D8C, #9333EA); font-size: 0.9rem;">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">Pendaftaran Terbaru</h6>
                            <small class="text-muted">Calon murid yang baru masuk ke sistem</small>
                        </div>
                    </div>
                    <a href="{{ route('admin.registrations.index') }}" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold text-purple" style="font-size: 0.78rem;">
                        Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                @if($recentRegistrations->isEmpty())
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-inbox fs-2 d-block mb-1 opacity-50"></i>
                        Belum ada data pendaftar baru.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="table-light">
                                <tr class="text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em; color: #64748B;">
                                    <th>Calon Murid</th>
                                    <th>Jenjang</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentRegistrations as $reg)
                                    @php
                                        $initial = strtoupper(mb_substr(trim((string) $reg->full_name), 0, 1)) ?: 'A';
                                        $gColor = \App\Models\Grade::colorFor($reg->grade?->code);
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 34px; height: 34px; background: {{ $gColor['bg'] }}; color: {{ $gColor['text'] }}; font-size: 0.82rem;">
                                                    {{ $initial }}
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark">{{ $reg->full_name }}</div>
                                                    <div class="text-muted" style="font-size: 0.72rem;">
                                                        <span class="font-monospace">{{ $reg->registration_number }}</span>
                                                        <span class="mx-1">•</span>
                                                        <span>{{ $reg->campus->name ?? '-' }}</span>
                                                        <span class="mx-1">•</span>
                                                        <span>{{ $reg->registered_at ? $reg->registered_at->diffForHumans() : '-' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><x-grade-badge :grade="$reg->grade" /></td>
                                        <td>
                                            @php
                                                $cls = match($reg->status) {
                                                    'Terdaftar' => 'status-terdaftar',
                                                    'Menunggu Validasi' => 'status-menunggu',
                                                    'Lolos Administrasi' => 'status-lolos',
                                                    'Layak Observasi' => 'status-layak',
                                                    'Dipanggil Observasi' => 'status-dipanggil',
                                                    'Diterima' => 'status-diterima',
                                                    default => 'status-ditolak'
                                                };
                                            @endphp
                                            <span class="status-pill {{ $cls }}" style="font-size: 0.72rem;">{{ $reg->status }}</span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.registrations.show', $reg->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.75rem;">
                                                Proses <i class="bi bi-chevron-right"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Distribusi & Target Kuota Kampus -->
            <div class="card border-0 rounded-4 shadow-sm bg-white p-3 p-md-4" style="border: 1px solid #ECE7F5 !important;">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 32px; height: 32px; background: linear-gradient(135deg, #0284C7, #2563EB); font-size: 0.9rem;">
                            <i class="bi bi-buildings-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">Distribusi Kampus &amp; Target Kuota</h6>
                            <small class="text-muted">Tahun Ajaran <strong>{{ $selectedYear->name }}</strong></small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <form method="GET" action="{{ route('admin.dashboard') }}" class="m-0">
                            <select name="dist_year_id" class="form-select form-select-sm rounded-pill px-3 fw-semibold" onchange="this.form.submit()" style="font-size: 0.78rem; background-color: #FAF7FC;">
                                @foreach($academicYears as $y)
                                    <option value="{{ $y->id }}" {{ $selectedYear->id == $y->id ? 'selected' : '' }}>
                                        TA {{ $y->name }} {{ $y->is_active ? '(Aktif)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#targetModal" style="font-size: 0.76rem; border-color: #9333EA; color: #6B2D8C;">
                            <i class="bi bi-bullseye me-1"></i>Atur Target
                        </button>
                    </div>
                </div>

                <!-- Ringkasan Total Tahun -->
                <div class="p-3 rounded-3 mb-3" style="background: linear-gradient(135deg, #FAF5FF 0%, #F3E8FF 100%); border: 1px solid #E9D8FD;">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                        <span class="small fw-bold text-purple">Capaian Keseluruhan TA {{ $selectedYear->name }}</span>
                        <div class="small">
                            <strong class="text-dark fs-6">{{ $totalRegisteredInYear }}</strong>
                            <span class="text-muted">/ {{ $totalTargetInYear > 0 ? $totalTargetInYear : '-' }} Target</span>
                            <span class="badge rounded-pill ms-1" style="background: #6B2D8C; color: #fff;">{{ $totalTargetPercent }}%</span>
                        </div>
                    </div>
                    <div class="progress" style="height: 8px; border-radius: 999px; background: #E9D8FD;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: {{ min($totalTargetPercent, 100) }}%; background: linear-gradient(90deg, #6B2D8C, #9333EA);"></div>
                    </div>
                </div>

                <!-- 2 Kampus Berdampingan -->
                <div class="row g-3">
                    @foreach($campusDistribution as $campDist)
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 border h-100" style="background: #FCFBFD; border-color: #ECE7F5 !important;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold text-dark small"><i class="bi bi-geo-alt-fill text-purple me-1"></i>{{ $campDist->campus->name }}</span>
                                    <span class="badge rounded-pill bg-white text-dark border fw-bold">{{ $campDist->total_registered }} Murid</span>
                                </div>
                                <div class="progress mb-3" style="height: 5px; border-radius: 999px; background: #EDE9FE;">
                                    <div class="progress-bar" style="width: {{ min($campDist->percent, 100) }}%; background: #6B2D8C;"></div>
                                </div>
                                <div class="d-flex flex-column gap-2">
                                    @foreach($campDist->grades as $gData)
                                        <div class="p-2 rounded-2 bg-white border" style="border-color: #F1EAFA !important; font-size: 0.78rem;">
                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                <span class="badge fw-bold" style="background: {{ $gData->color['bg'] }}; color: {{ $gData->color['text'] }}; font-size: 0.7rem;">
                                                    {{ $gData->grade->code }}
                                                </span>
                                                <span>
                                                    <strong class="text-dark">{{ $gData->count }}</strong>
                                                    <span class="text-muted">/ {{ $gData->target > 0 ? $gData->target : '-' }}</span>
                                                </span>
                                            </div>
                                            <div class="progress" style="height: 4px; border-radius: 999px; background: #F1F5F9;">
                                                <div class="progress-bar" style="width: {{ min($gData->percent, 100) }}%; background: {{ $gData->color['bar'] }};"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- Kolom Kanan: Agenda Observasi & Statistik Jenjang/Kategori -->
        <div class="col-lg-4 d-flex flex-column gap-4">

            <!-- Agenda Observasi Mendatang -->
            <div class="card border-0 rounded-4 shadow-sm bg-white p-3 p-md-4" style="border: 1px solid #ECE7F5 !important;">
                <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 32px; height: 32px; background: linear-gradient(135deg, #D97706, #F59E0B); font-size: 0.9rem;">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">Agenda Observasi</h6>
                            <small class="text-muted">Jadwal terdekat</small>
                        </div>
                    </div>
                    <span class="badge rounded-pill px-2 py-1 fw-semibold" style="background: #F3E8FF; color: #6B2D8C; font-size: 0.72rem;">
                        {{ $upcomingObservations->count() }} Terjadwal
                    </span>
                </div>

                @if($upcomingObservations->isEmpty())
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-calendar2-check fs-2 d-block mb-1 opacity-50"></i>
                        Belum ada jadwal observasi.
                    </div>
                @else
                    <div class="d-flex flex-column gap-2">
                        @foreach($upcomingObservations as $obs)
                            @php $obsCarbon = \Carbon\Carbon::parse($obs->observation_date); @endphp
                            <a href="{{ route('admin.registrations.show', $obs->id) }}" class="text-decoration-none p-2 rounded-3 border d-flex align-items-center gap-3 dash-obs-item" style="background: #FAF7FC; border-color: #E9D8FD !important;">
                                <div class="rounded-3 text-center bg-white border px-2 py-1 flex-shrink-0" style="min-width: 48px; border-color: #D8B4FE !important;">
                                    <div class="fw-bold text-purple lh-1" style="font-size: 1rem;">{{ $obsCarbon->format('d') }}</div>
                                    <div class="text-uppercase text-muted fw-bold" style="font-size: 0.62rem;">{{ $obsCarbon->translatedFormat('M') }}</div>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex align-items-center justify-content-between gap-1 mb-0.5">
                                        <span class="fw-bold text-dark small text-truncate">{{ $obs->full_name }}</span>
                                        <x-grade-badge :grade="$obs->grade" size="sm" />
                                    </div>
                                    <div class="text-muted" style="font-size: 0.73rem;">
                                        <i class="bi bi-clock me-1 text-purple"></i>{{ substr($obs->observation_time, 0, 5) }} WIB
                                        @if($obs->observation_room)
                                            <span class="mx-1">•</span>{{ $obs->observation_room }}
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Statistik Ringkas (Tab: Per Jenjang | Kategori Siswa) -->
            <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden" style="border: 1px solid #ECE7F5 !important;">
                <div class="p-2 bg-light border-bottom">
                    <ul class="nav nav-pills nav-fill gap-1 dash-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active rounded-pill py-1.5 px-2 small fw-semibold" data-bs-toggle="pill" data-bs-target="#dash-grade-tab" type="button" role="tab">
                                Per Jenjang
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-pill py-1.5 px-2 small fw-semibold" data-bs-toggle="pill" data-bs-target="#dash-cat-tab" type="button" role="tab">
                                Kategori Siswa
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="tab-content p-3">
                    <!-- Tab 1: Per Jenjang (Dengan Visual Progress Bar Berwarna) -->
                    <div class="tab-pane fade show active" id="dash-grade-tab" role="tabpanel">
                        <div class="d-flex flex-column gap-2">
                            @foreach($perGrade as $g)
                                <a href="{{ route('admin.registrations.index', ['grade_id' => $g->id]) }}" class="text-decoration-none p-2 rounded-3 border bg-white dash-grade-row d-block">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1.5">
                                        <div class="d-flex align-items-center gap-2">
                                            <x-grade-badge :code="$g->code" size="sm" />
                                            <div>
                                                <div class="fw-semibold text-dark small lh-1">{{ $g->name }}</div>
                                                <small class="text-muted" style="font-size: 0.7rem;">Diterima: {{ $g->diterima }}</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <span class="fw-bold text-dark">{{ $g->total }}</span>
                                            <span class="text-muted small">({{ $g->percentage }}%)</span>
                                        </div>
                                    </div>
                                    <div class="progress" style="height: 5px; border-radius: 999px; background: #F1F5F9;">
                                        <div class="progress-bar" style="width: {{ $g->percentage }}%; background: {{ $g->color['bar'] }};"></div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tab 2: Kategori Siswa -->
                    <div class="tab-pane fade" id="dash-cat-tab" role="tabpanel">
                        <div class="row g-2">
                            @php $totCat = max($categories->sum('count'), 1); @endphp
                            @foreach($categories as $cat)
                                @php $pct = round(($cat->count / $totCat) * 100); @endphp
                                <div class="col-6">
                                    <div class="p-2.5 rounded-3 text-center border" style="background: #FAF8FC; border-color: #F1EAFA !important;">
                                        <div class="text-muted small mb-1 text-truncate" style="font-size: 0.74rem;">{{ $cat->name }}</div>
                                        <div class="fs-4 fw-bold text-dark" style="font-family: 'Arsenica Antiqua', Georgia, serif;">{{ $cat->count }}</div>
                                        <span class="badge rounded-pill bg-white text-muted border" style="font-size: 0.68rem;">{{ $pct }}%</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal Atur Target Kuota Pendaftaran -->
<div class="modal fade" id="targetModal" tabindex="-1" aria-labelledby="targetModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-bottom py-3" style="background:#FAF7FC;">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="targetModalLabel" style="font-family:'Arsenica Antiqua', Georgia, serif;">
                        <i class="bi bi-bullseye me-1 text-primary"></i> Atur Target Kuota Murid
                    </h5>
                    <small class="text-muted">Tahun Ajaran: <b>{{ $selectedYear->name }}</b></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.dashboard.save-targets') }}">
                @csrf
                <input type="hidden" name="academic_year_id" value="{{ $selectedYear->id }}">
                <div class="modal-body p-4" style="max-height:70vh;overflow-y:auto;">
                    <p class="text-muted small mb-3">
                        Tentukan target kuota penerimaan murid baru untuk masing-masing jenjang di tiap kampus pada Tahun Ajaran <b>{{ $selectedYear->name }}</b>.
                    </p>

                    <div class="d-flex flex-column gap-4">
                        @foreach($campuses as $camp)
                            <div class="p-3 rounded-3 border" style="background:#FDFBFF;border-color:#EDE5F5 !important;">
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <div style="width:28px;height:28px;border-radius:6px;background:#6B2D8C;color:#fff;display:flex;align-items:center;justify-content:center;font-size:0.8rem;">
                                        <i class="bi bi-buildings-fill"></i>
                                    </div>
                                    <h6 class="fw-bold mb-0 text-dark">{{ $camp->name }}</h6>
                                </div>

                                <div class="row g-3">
                                    @foreach($activeGrades as $grd)
                                        @php
                                            $val = \App\Models\InformationSetting::get("target_{$selectedYear->id}_{$camp->id}_{$grd->id}", '');
                                        @endphp
                                        <div class="col-sm-6 col-md-4">
                                            <label class="form-label small fw-semibold text-muted mb-1" style="font-size:0.75rem;">
                                                Target {{ $grd->code }} ({{ $grd->name }})
                                            </label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="targets[{{ $camp->id }}][{{ $grd->id }}]" class="form-control fw-bold" placeholder="0" min="0" value="{{ $val }}">
                                                <span class="input-group-text small text-muted" style="font-size:0.75rem;">Murid</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer border-top py-2 px-4" style="background:#FAF7FC;">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-azhar rounded-pill px-4">
                        <i class="bi bi-check-lg me-1"></i> Simpan Target
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('head')
<style>
    .text-purple { color: #6B2D8C !important; }
    .shadow-2xs { box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04); }
    .dash-kpi-card { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .dash-kpi-card .dash-kpi-arrow { opacity: 0.4; transition: transform 0.2s ease, opacity 0.2s ease; }
    .dash-kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(107, 45, 140, 0.1) !important;
    }
    .dash-kpi-card:hover .dash-kpi-arrow {
        opacity: 1;
        transform: translate(2px, -2px);
    }
    .dash-obs-item, .dash-grade-row { transition: all 0.18s ease; }
    .dash-obs-item:hover { background: #F3E8FF !important; transform: translateX(2px); }
    .dash-grade-row:hover { border-color: #D8B4FE !important; background: #FAF5FF !important; }
    .dash-tabs .nav-link { color: #475569; }
    .dash-tabs .nav-link.active {
        background: linear-gradient(135deg, #3A154F 0%, #6B2D8C 100%) !important;
        color: #FFFFFF !important;
        box-shadow: 0 3px 10px rgba(107, 45, 140, 0.2);
    }
</style>
@endpush
@endsection
