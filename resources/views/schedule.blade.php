@extends('layouts.public')
@section('title', 'Jadwal Pendaftaran - Al-Azhar Cairo Palembang')

@section('content')
<!-- Hero Section (Gradasi Khas Al-Azhar Cairo) -->
<section class="schedule-hero py-4 py-md-5 text-white position-relative overflow-hidden text-center">
    <div class="container position-relative py-2" style="z-index: 2; max-width: 840px;">
        <div class="d-inline-block mb-3" style="background: rgba(167, 139, 250, 0.24); backdrop-filter: blur(8px); border: 1px solid rgba(233, 216, 253, 0.28); padding: 0.35rem 1.25rem; transform: skewX(-18deg); border-radius: 4px; font-size: 0.8rem; letter-spacing: 0.04em; font-weight: 600;">
            <span class="d-inline-flex align-items-center gap-2" style="transform: skewX(18deg);">
                <i class="bi bi-calendar-event text-warning"></i> KALENDER &amp; AGENDA PPDB
            </span>
        </div>
        <h1 class="display-6 fw-bold mb-2.5" style="font-family: 'Arsenica Antiqua', Georgia, serif; letter-spacing: -0.01em;">
            Jadwal Pendaftaran Murid Baru
        </h1>
        <p class="mb-3 text-white-50 mx-auto" style="max-width: 660px; font-size: 0.95rem; line-height: 1.6;">
            Informasi lengkap periode gelombang pendaftaran, pelaksanaan observasi tatap muka, dan pengumuman resmi penerimaan murid baru
            @if($activeYear)
                <strong>Tahun Ajaran {{ $activeYear->name }}</strong>.
            @else
                Al-Azhar Cairo Palembang.
            @endif
        </p>

        <!-- Status Pill Pendaftaran Online Aktif -->
        <div class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill bg-white text-dark shadow-sm" style="font-size: 0.84rem; font-weight: 600;">
            <span class="live-pulse-dot flex-shrink-0"></span>
            <span class="text-secondary">Pendaftaran Online:</span>
            <span class="text-success fw-bold">Dibuka 24 Jam</span>
        </div>
    </div>
</section>

<!-- Content Section: Kartu Jadwal Menarik & Sederhana -->
<section class="py-4 py-md-5" style="background: #FAF7FC;">
    <div class="container py-2" style="max-width: 1160px;">

        <!-- Header Info Singkat -->
        <div class="text-center mb-4 pb-1">
            <span class="badge rounded-pill px-3 py-1.5 fw-semibold" style="background: #F3E8FF; color: #6B2D8C; font-size: 0.82rem; border: 1px solid #E9D8FD;">
                <i class="bi bi-clock-history me-1"></i> Rangkaian Gelombang & Tahapan Seleksi
            </span>
        </div>

        <!-- Grid Kartu Jadwal -->
        @php
            $colClass = count($schedules) <= 3 ? 'col-12 col-md-6 col-lg-4' : 'col-12 col-md-6 col-lg-3';
        @endphp

        <div class="row g-4 g-xl-4.5 justify-content-center align-items-stretch mb-4 mb-lg-5">
            @forelse($schedules as $s)
                <div class="{{ $colClass }}">
                    <div class="card h-100 border bg-white d-flex flex-column schedule-card position-relative" style="border-color: {{ $s['border'] }} !important;">
                        
                        <!-- Top Accent Line -->
                        <div class="schedule-card-top-bar" style="background: {{ $s['color'] }};"></div>

                        <!-- Card Header: Icon & Badge -->
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="schedule-icon-box rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background: {{ $s['bg'] }}; color: {{ $s['color'] }}; font-size: 1.35rem; border: 1px solid {{ $s['border'] }};">
                                <i class="bi {{ $s['icon'] }}"></i>
                            </div>
                            <span class="badge rounded-pill fw-semibold px-3 py-1.5" style="background: {{ $s['bg'] }}; color: {{ $s['color'] }}; font-size: 0.74rem; border: 1px solid {{ $s['border'] }};">
                                {{ $s['badge'] }}
                            </span>
                        </div>

                        <!-- Judul Agenda -->
                        <h2 class="h5 fw-bold text-dark mb-3 schedule-title" style="font-family: 'Arsenica Antiqua', Georgia, serif; font-size: 1.25rem;">
                            {{ $s['title'] }}
                        </h2>

                        <!-- Highlight Periode Waktu / Tanggal -->
                        <div class="schedule-date-box p-3 rounded-4 mb-3.5 d-flex align-items-center gap-3" style="background: {{ $s['bg'] }}; border: 1.5px solid {{ $s['border'] }};">
                            <div class="date-icon-circle rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: rgba(255, 255, 255, 0.85); box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
                                <i class="bi bi-calendar2-check-fill" style="color: {{ $s['color'] }}; font-size: 1.15rem;"></i>
                            </div>
                            <div class="lh-sm">
                                <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.05em;">Periode Pendaftaran</small>
                                <span class="fw-bold d-block mt-0.5" style="color: {{ $s['color'] }}; font-size: 1rem; line-height: 1.35;">
                                    {{ $s['date'] }}
                                </span>
                            </div>
                        </div>

                        <!-- Deskripsi Singkat -->
                        <p class="text-secondary small mb-4 flex-grow-1" style="font-size: 0.86rem; line-height: 1.65; color: #4B5563 !important;">
                            {{ $s['desc'] }}
                        </p>

                        <!-- Action Footer: Full-Width Styled Pill Button -->
                        <div class="pt-3 border-top mt-auto" style="border-color: #F3E8FF !important;">
                            @if(!empty($s['action']))
                                <a href="{{ $s['action']['url'] }}" class="btn btn-sm w-100 py-2 rounded-pill fw-semibold d-inline-flex align-items-center justify-content-center gap-2 schedule-action-btn" style="background: {{ $s['bg'] }}; color: {{ $s['color'] }}; border: 1.5px solid {{ $s['border'] }}; font-size: 0.84rem;">
                                    <span>{{ $s['action']['label'] }}</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            @else
                                <div class="py-2 text-center rounded-pill small fw-semibold" style="background: #F9FAFB; color: #6B7280; border: 1px solid #E5E7EB; font-size: 0.8rem;">
                                    <i class="bi bi-check-circle-fill text-success me-1"></i> Agenda Resmi Sekolah
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 col-md-8 text-center py-4">
                    <div class="card border rounded-4 p-4 bg-white shadow-xs">
                        <i class="bi bi-calendar-x text-muted display-6 mb-2"></i>
                        <h3 class="h6 fw-bold">Jadwal Sedang Disiapkan</h3>
                        <p class="text-secondary small mb-0">Silakan hubungi pihak sekolah atau sekretariat PPDB untuk informasi jadwal pendaftaran terkini.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Ketentuan & Catatan Penting -->
        <div class="card border-0 rounded-4 shadow-xs p-3 p-md-4 mb-4" style="background: #FFFFFF; border: 1.5px solid #E9D8FD !important;">
            <div class="d-flex flex-column flex-sm-row align-items-start gap-2 gap-sm-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: #F3E8FF; color: #6B2D8C; font-size: 1.15rem;">
                        <i class="bi bi-info-circle-fill"></i>
                    </div>
                    <strong class="text-dark d-sm-none" style="font-size: 0.92rem;">Catatan &amp; Ketentuan Jadwal PPDB:</strong>
                </div>
                <div class="small text-secondary flex-grow-1" style="line-height: 1.65;">
                    <strong class="text-dark d-none d-sm-block mb-2" style="font-size: 0.92rem;">
                        <i class="bi bi-pin-angle-fill text-purple me-1"></i> Catatan &amp; Ketentuan Jadwal PPDB:
                    </strong>
                    <ul class="mb-0 ps-3">
                        <li class="mb-1"><strong>Kuota Terbatas:</strong> Setiap jenjang (PG, TK, SD, SMP) memiliki batas kuota rombongan belajar. Pendaftaran dapat ditutup lebih awal apabila kuota telah terpenuhi.</li>
                        <li class="mb-1"><strong>Observasi Bertahap:</strong> Pelaksanaan observasi tatap muka calon murid dan wawancara orang tua dijadwalkan secara berkala dan diinformasikan panitia melalui WhatsApp.</li>
                        <li><strong>Kemudahan Online:</strong> Seluruh pengisian formulir biodata dan unggah data dilakukan secara daring tanpa perlu hadir mengantre di sekolah.</li>
                        @foreach($extraNotes as $note)
                            <li class="mt-1">{{ $note }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <!-- Quick Action Card (WhatsApp & Daftar) -->
        <div class="card border-0 rounded-4 shadow-xs p-3 p-md-4" style="background: linear-gradient(135deg, #FAF7FD 0%, #F4EEF8 100%); border: 1.5px solid #E9D8FD !important;">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="small text-secondary">
                    <strong class="text-dark d-block mb-1" style="font-size: 0.95rem;">Ingin Konfirmasi Jadwal atau Konsultasi?</strong>
                    <span>Panitia PPDB Al-Azhar Cairo Palembang siap melayani dan mendampingi proses pendaftaran putra/putri Anda.</span>
                </div>
                <div class="d-flex align-items-center gap-2 flex-shrink-0 justify-content-md-end flex-wrap req-action-buttons">
                    @php
                        $phone = $settings['contact_phone'] ?? '0711-000-0000';
                        $cleanPhone = preg_replace('/[^0-9+]/', '', (string)$phone);
                        $waNumber = preg_replace('/^0/', '62', $cleanPhone);
                    @endphp
                    @if($waNumber)
                        <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Panitia%20PPDB%20Al-Azhar%20Cairo%20Palembang,%20saya%20ingin%20bertanya%20seputar%20jadwal%20pendaftaran" target="_blank" class="btn btn-whatsapp rounded-pill fw-semibold shadow-2xs d-inline-flex align-items-center justify-content-center gap-2 text-nowrap">
                            <i class="bi bi-whatsapp wa-btn-icon"></i>
                            <span>Chat WhatsApp</span>
                        </a>
                    @endif
                    <a href="{{ route('info.alur') }}" class="btn btn-outline-secondary btn-req-flow rounded-pill fw-semibold shadow-2xs d-inline-flex align-items-center justify-content-center gap-2 text-nowrap bg-white" style="font-size: 0.84rem; padding: 0.48rem 1.15rem;">
                        <i class="bi bi-diagram-3"></i>
                        <span>Lihat Alur PPDB</span>
                    </a>
                    <a href="{{ route('registration.create') }}" class="shiny-cta shiny-cta-sm text-nowrap">
                        <span>Daftar Sekarang <i class="bi bi-arrow-right"></i></span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tombol Kembali -->
        <div class="text-center mt-4">
            <a href="{{ route('landing') }}" class="btn btn-sm btn-link text-decoration-none text-muted">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
            </a>
        </div>

    </div>
</section>

@push('head')
<style>
    /* Hero Style (Konsisten dengan Beranda & Alur) */
    .schedule-hero {
        background: linear-gradient(135deg, #240A34 0%, var(--azhar-green-dark, #3A154F) 55%, var(--azhar-green, #6B2D8C) 100%);
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .schedule-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle at 15% 20%, rgba(167, 139, 250, 0.18), transparent 40%), radial-gradient(circle at 85% 80%, rgba(255, 255, 255, 0.06), transparent 40%);
        pointer-events: none;
    }

    /* Live Pulsing Dot */
    .live-pulse-dot {
        width: 8px;
        height: 8px;
        background-color: #10B981;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        animation: pulseGreen 1.8s infinite;
    }
    @keyframes pulseGreen {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 7px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    /* Card Jadwal */
    .schedule-card {
        padding: 2.15rem 1.75rem !important;
        border-radius: 1.35rem !important;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }
    .schedule-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 32px rgba(107, 45, 140, 0.12) !important;
    }
    .schedule-card-top-bar {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        border-top-left-radius: 1.35rem;
        border-top-right-radius: 1.35rem;
    }
    .schedule-icon-box {
        transition: transform 0.3s ease;
    }
    .schedule-card:hover .schedule-icon-box {
        transform: scale(1.1) rotate(5deg);
    }
    .schedule-title {
        letter-spacing: -0.015em;
    }
    .schedule-date-box {
        transition: all 0.25s ease;
    }
    .schedule-card:hover .schedule-date-box {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
    .schedule-action-btn {
        transition: all 0.25s ease;
    }
    .schedule-action-btn:hover {
        transform: translateY(-2px);
        filter: brightness(0.96);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    }

    /* WhatsApp & Action Buttons */
    .btn-whatsapp {
        background-color: #25D366;
        color: #FFFFFF !important;
        border: 1px solid #20BA5A;
        font-size: 0.84rem;
        padding: 0.48rem 1.15rem;
        letter-spacing: 0.01em;
        transition: all 0.2s ease;
        text-decoration: none;
        line-height: 1.4;
    }
    .btn-whatsapp:hover {
        background-color: #1EBE5D;
        border-color: #1AA852;
        color: #FFFFFF !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(37, 211, 102, 0.35);
    }
    .wa-btn-icon {
        font-size: 1.12rem;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .btn-req-register {
        font-size: 0.84rem;
        padding: 0.48rem 1.15rem;
        letter-spacing: 0.01em;
        line-height: 1.4;
    }

    @media (max-width: 768px) {
        .schedule-hero {
            padding-top: 2rem !important;
            padding-bottom: 2rem !important;
        }
        .display-6 {
            font-size: 1.6rem;
        }
        .schedule-card {
            padding: 1.4rem 1.25rem !important;
        }
        .req-action-buttons {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem !important;
        }
        .req-action-buttons .btn-whatsapp,
        .req-action-buttons .btn-req-flow {
            flex: 1 1 calc(50% - 0.25rem);
            font-size: 0.8rem !important;
            padding: 0.5rem 0.75rem !important;
            text-align: center;
            justify-content: center;
        }
        .req-action-buttons .shiny-cta {
            width: 100%;
            display: flex !important;
            justify-content: center;
            text-align: center;
            padding: 0.65rem 1.25rem !important;
        }
    }
</style>
@endpush
@endsection

