@extends('layouts.public')
@section('title', 'Alur Pendaftaran - Al-Azhar Cairo Palembang')

@section('content')
<!-- Hero Section (Gradasi Khas Al-Azhar Cairo) -->
<section class="flow-hero py-4 py-md-5 text-white position-relative overflow-hidden text-center">
    <div class="container position-relative py-2" style="z-index: 2; max-width: 840px;">
        <div class="d-inline-block mb-3" style="background: rgba(167, 139, 250, 0.24); backdrop-filter: blur(8px); border: 1px solid rgba(233, 216, 253, 0.28); padding: 0.35rem 1.25rem; transform: skewX(-18deg); border-radius: 4px; font-size: 0.8rem; letter-spacing: 0.04em; font-weight: 600;">
            <span class="d-inline-flex align-items-center gap-2" style="transform: skewX(18deg);">
                <i class="bi bi-diagram-3-fill text-warning"></i> PANDUAN RESMI ALUR PPDB
            </span>
        </div>
        <h1 class="display-6 fw-bold mb-2" style="font-family: 'Arsenica Antiqua', Georgia, serif; letter-spacing: -0.01em;">
            Alur Pendaftaran Murid Baru
        </h1>
        <p class="mb-0 text-white-50 mx-auto" style="max-width: 660px; font-size: 0.95rem; line-height: 1.6;">
            Panduan 8 tahapan alur penerimaan murid baru Al-Azhar Cairo Palembang, terbagi dalam proses pendaftaran online mandiri hingga observasi & pengumuman resmi.
        </p>
    </div>
</section>

<!-- Flowchart Section -->
<section class="py-4 py-md-5" style="background: #FAF7FC;">
    <div class="container py-2" style="max-width: 1220px;">
        
        @php
            $phase1 = array_slice($steps, 0, 4);
            $phase2 = array_slice($steps, 4, 4);
        @endphp

        <!-- ========================================== -->
        <!-- TAMPILAN DESKTOP: DUA FASE DENGAN FLOW TRACK -->
        <!-- ========================================== -->
        <div class="d-none d-lg-block">
            
            <!-- FASE 1: PENDAFTARAN ONLINE & JALUR ALUMNI (LANGKAH 1 - 4) -->
            <div class="flow-phase-card bg-white rounded-4 border p-4 mb-4 shadow-xs" style="border-color: #E9D8FD !important;">
                <!-- Header Fase 1 -->
                <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom" style="border-color: #F3E8FF !important;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 42px; height: 42px; background: linear-gradient(135deg, #6B2D8C, #9333EA);">
                            <i class="bi bi-laptop fs-5"></i>
                        </div>
                        <div>
                            <span class="badge rounded-pill px-3 py-1 fw-bold text-uppercase" style="background: #F3E8FF; color: #6B2D8C; font-size: 0.7rem; letter-spacing: 0.05em;">FASE 1 • MANDIRI ONLINE</span>
                            <h2 class="h5 fw-bold mb-0 text-dark mt-1" style="font-family: 'Arsenica Antiqua', Georgia, serif;">Pendaftaran Online &amp; Jalur Alumni</h2>
                        </div>
                    </div>
                    <div class="small text-muted d-flex align-items-center gap-2">
                        <i class="bi bi-clock-history text-purple"></i>
                        <span>Dilakukan langsung oleh Orang Tua / Wali</span>
                    </div>
                </div>

                <!-- Track Flow Bar (Langkah 1 s/d 4) -->
                <div class="flow-track-wrapper position-relative mb-4 px-3">
                    <div class="flow-track-line">
                        <div class="flow-track-pulse"></div>
                    </div>
                    <div class="row text-center position-relative" style="z-index: 2;">
                        @foreach($phase1 as $idx => $s)
                            <div class="col-3">
                                <div class="d-inline-flex flex-column align-items-center">
                                    <div class="flow-track-node shadow-xs">
                                        <span>0{{ $s['step'] }}</span>
                                    </div>
                                    <span class="track-label mt-2 fw-semibold text-secondary small">Langkah {{ $s['step'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 4 Kolom Kartu Fase 1 -->
                <div class="row g-3 g-xl-4 align-items-stretch">
                    @foreach($phase1 as $idx => $s)
                        <div class="col-3">
                            <div class="card h-100 border bg-white d-flex flex-column flow-node-card position-relative" style="border-color: #EDE9FE !important; background: #FAF8FD !important;">
                                <!-- Icon & Tag -->
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="flow-icon-circle rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: {{ $s['badge_color'] }}; color: {{ $s['text_color'] }}; font-size: 1.25rem;">
                                        <i class="bi {{ $s['icon'] }}"></i>
                                    </div>
                                    <span class="badge rounded-pill fw-semibold px-3 py-1" style="background: {{ $s['badge_color'] }}; color: {{ $s['text_color'] }}; font-size: 0.72rem;">
                                        {{ $s['tag'] }}
                                    </span>
                                </div>

                                <!-- Judul -->
                                <h3 class="fw-bold text-dark mb-2 flow-card-title">
                                    {{ $s['title'] }}
                                </h3>

                                <!-- Deskripsi -->
                                <p class="text-secondary small flex-grow-1">
                                    {{ $s['desc'] }}
                                </p>

                                <!-- Action Button if any -->
                                <div class="pt-3 border-top mt-auto" style="border-color: #EDE9FE !important;">
                                    @if(!empty($s['action_url']))
                                        <a href="{{ $s['action_url'] }}" class="btn btn-sm btn-link text-decoration-none p-0 fw-semibold d-inline-flex align-items-center gap-1" style="color: {{ $s['text_color'] }}; font-size: 0.8rem;">
                                            <span>{{ $s['action_label'] }}</span>
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                    @else
                                        <span class="text-muted small d-inline-flex align-items-center gap-1" style="font-size: 0.78rem;">
                                            <i class="bi bi-check2-circle text-success"></i> Proses Otomatis
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- TRANSITION CONNECTOR BRIDGE ANTARA FASE 1 & FASE 2 -->
            <div class="my-4 py-2 text-center position-relative">
                <div class="flow-bridge-line"></div>
                <div class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill bg-white shadow-xs border border-purple position-relative" style="z-index: 3;">
                    <span class="spinner-grow spinner-grow-sm text-purple" role="status" aria-hidden="true" style="width: 10px; height: 10px;"></span>
                    <span class="fw-semibold small text-dark">Data Berhasil Dikirim ke Sistem PPDB</span>
                    <i class="bi bi-arrow-down text-purple fw-bold animate-bounce-y"></i>
                    <span class="badge rounded-pill text-purple bg-light-purple small">Lanjut ke Proses Sekolah</span>
                </div>
            </div>

            <!-- FASE 2: VERIFIKASI & SELEKSI SEKOLAH (LANGKAH 5 - 8) -->
            <div class="flow-phase-card bg-white rounded-4 border p-4 mb-4 shadow-xs" style="border-color: #E9D8FD !important;">
                <!-- Header Fase 2 -->
                <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom" style="border-color: #F3E8FF !important;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 42px; height: 42px; background: linear-gradient(135deg, #10B981, #059669);">
                            <i class="bi bi-buildings fs-5"></i>
                        </div>
                        <div>
                            <span class="badge rounded-pill px-3 py-1 fw-bold text-uppercase" style="background: #ECFDF5; color: #047857; font-size: 0.7rem; letter-spacing: 0.05em;">FASE 2 • TAHAPAN SEKOLAH</span>
                            <h2 class="h5 fw-bold mb-0 text-dark mt-1" style="font-family: 'Arsenica Antiqua', Georgia, serif;">Pembayaran, Observasi, SK Hasil &amp; PORSIS</h2>
                        </div>
                    </div>
                    <div class="small text-muted d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-success"></i>
                        <span>Diproses oleh Panitia PPDB Al-Azhar Cairo</span>
                    </div>
                </div>

                <!-- Track Flow Bar (Langkah 5 s/d 8) -->
                <div class="flow-track-wrapper position-relative mb-4 px-3">
                    <div class="flow-track-line flow-track-line-green">
                        <div class="flow-track-pulse flow-track-pulse-green"></div>
                    </div>
                    <div class="row text-center position-relative" style="z-index: 2;">
                        @foreach($phase2 as $idx => $s)
                            <div class="col-3">
                                <div class="d-inline-flex flex-column align-items-center">
                                    <div class="flow-track-node flow-track-node-green shadow-xs">
                                        <span>0{{ $s['step'] }}</span>
                                    </div>
                                    <span class="track-label mt-2 fw-semibold text-secondary small">Langkah {{ $s['step'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 4 Kolom Kartu Fase 2 -->
                <div class="row g-3 g-xl-4 align-items-stretch">
                    @foreach($phase2 as $idx => $s)
                        <div class="col-3">
                            <div class="card h-100 border bg-white d-flex flex-column flow-node-card position-relative" style="border-color: #EDE9FE !important; background: #FAF8FD !important;">
                                <!-- Icon & Tag -->
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="flow-icon-circle rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: {{ $s['badge_color'] }}; color: {{ $s['text_color'] }}; font-size: 1.25rem;">
                                        <i class="bi {{ $s['icon'] }}"></i>
                                    </div>
                                    <span class="badge rounded-pill fw-semibold px-3 py-1" style="background: {{ $s['badge_color'] }}; color: {{ $s['text_color'] }}; font-size: 0.72rem;">
                                        {{ $s['tag'] }}
                                    </span>
                                </div>

                                <!-- Judul -->
                                <h3 class="fw-bold text-dark mb-2 flow-card-title">
                                    {{ $s['title'] }}
                                </h3>

                                <!-- Deskripsi -->
                                <p class="text-secondary small flex-grow-1">
                                    {{ $s['desc'] }}
                                </p>

                                <!-- Action Button if any -->
                                <div class="pt-3 border-top mt-auto" style="border-color: #EDE9FE !important;">
                                    @if(!empty($s['action_url']))
                                        <a href="{{ $s['action_url'] }}" class="btn btn-sm btn-link text-decoration-none p-0 fw-semibold d-inline-flex align-items-center gap-1" style="color: {{ $s['text_color'] }}; font-size: 0.8rem;">
                                            <span>{{ $s['action_label'] }}</span>
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                    @else
                                        <span class="text-muted small d-inline-flex align-items-center gap-1" style="font-size: 0.78rem;">
                                            <i class="bi bi-hourglass-split text-warning"></i> Menunggu Jadwal
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- ========================================== -->
        <!-- TAMPILAN MOBILE & TABLET: VERTICAL TIMELINE -->
        <!-- ========================================== -->
        <div class="d-block d-lg-none mb-4">
            
            <!-- Fase 1 Label Mobile -->
            <div class="d-flex align-items-center gap-2 mb-3 px-1">
                <span class="badge rounded-pill px-3 py-1.5 fw-bold" style="background: #F3E8FF; color: #6B2D8C; font-size: 0.78rem;">
                    FASE 1: PENDAFTARAN ONLINE (1 - 4)
                </span>
            </div>

            <div class="vertical-timeline position-relative ps-4 ps-sm-5 mb-4">
                <div class="timeline-trail-line"></div>

                @foreach($phase1 as $s)
                    <div class="timeline-node mb-3.5 position-relative">
                        <!-- Number Node -->
                        <div class="timeline-badge rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-xs">
                            0{{ $s['step'] }}
                        </div>

                        <!-- Card Content -->
                        <div class="card border rounded-4 shadow-xs bg-white p-3 p-sm-3.5 flow-mobile-card" style="border-color: #EDE9FE !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge rounded-pill fw-semibold px-2 py-0.5" style="background: {{ $s['badge_color'] }}; color: {{ $s['text_color'] }}; font-size: 0.72rem;">
                                    {{ $s['tag'] }}
                                </span>
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; background: {{ $s['badge_color'] }}; color: {{ $s['text_color'] }}; font-size: 1rem;">
                                    <i class="bi {{ $s['icon'] }}"></i>
                                </div>
                            </div>

                            <h3 class="h6 fw-bold text-dark mb-1.5" style="font-size: 0.95rem; line-height: 1.4;">
                                {{ $s['title'] }}
                            </h3>

                            <p class="text-secondary small mb-2.5" style="font-size: 0.83rem; line-height: 1.5; color: #4B5563 !important;">
                                {{ $s['desc'] }}
                            </p>

                            @if(!empty($s['action_url']))
                                <div class="pt-2 border-top" style="border-color: #F3E8FF !important;">
                                    <a href="{{ $s['action_url'] }}" class="btn btn-sm btn-link text-decoration-none p-0 fw-semibold d-inline-flex align-items-center gap-1" style="color: {{ $s['text_color'] }}; font-size: 0.8rem;">
                                        <span>{{ $s['action_label'] }}</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Fase 2 Label Mobile -->
            <div class="d-flex align-items-center gap-2 mb-3 mt-4 px-1">
                <span class="badge rounded-pill px-3 py-1.5 fw-bold" style="background: #ECFDF5; color: #047857; font-size: 0.78rem;">
                    FASE 2: PROSES SEKOLAH (5 - 8)
                </span>
            </div>

            <div class="vertical-timeline position-relative ps-4 ps-sm-5">
                <div class="timeline-trail-line" style="background: linear-gradient(180deg, #10B981, #6EE7B7, #D1FAE5) !important;"></div>

                @foreach($phase2 as $s)
                    <div class="timeline-node mb-3.5 position-relative">
                        <!-- Number Node -->
                        <div class="timeline-badge rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-xs" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%) !important;">
                            0{{ $s['step'] }}
                        </div>

                        <!-- Card Content -->
                        <div class="card border rounded-4 shadow-xs bg-white p-3 p-sm-3.5 flow-mobile-card" style="border-color: #EDE9FE !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge rounded-pill fw-semibold px-2 py-0.5" style="background: {{ $s['badge_color'] }}; color: {{ $s['text_color'] }}; font-size: 0.72rem;">
                                    {{ $s['tag'] }}
                                </span>
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; background: {{ $s['badge_color'] }}; color: {{ $s['text_color'] }}; font-size: 1rem;">
                                    <i class="bi {{ $s['icon'] }}"></i>
                                </div>
                            </div>

                            <h3 class="h6 fw-bold text-dark mb-1.5" style="font-size: 0.95rem; line-height: 1.4;">
                                {{ $s['title'] }}
                            </h3>

                            <p class="text-secondary small mb-2.5" style="font-size: 0.83rem; line-height: 1.5; color: #4B5563 !important;">
                                {{ $s['desc'] }}
                            </p>

                            @if(!empty($s['action_url']))
                                <div class="pt-2 border-top" style="border-color: #F3E8FF !important;">
                                    <a href="{{ $s['action_url'] }}" class="btn btn-sm btn-link text-decoration-none p-0 fw-semibold d-inline-flex align-items-center gap-1" style="color: {{ $s['text_color'] }}; font-size: 0.8rem;">
                                        <span>{{ $s['action_label'] }}</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

        <!-- ========================================== -->
        <!-- BANNER BANTUAN & QUICK ACTION              -->
        <!-- ========================================== -->
        <div class="card border-0 rounded-4 shadow-xs mt-4 mt-lg-5 p-3 p-md-4" style="background: linear-gradient(135deg, #FAF7FD 0%, #F4EEF8 100%); border: 1.5px solid #E9D8FD !important;">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex flex-column flex-sm-row align-items-start gap-2 gap-sm-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: #F3E8FF; color: #6B2D8C; font-size: 1.15rem;">
                            <i class="bi bi-info-circle-fill"></i>
                        </div>
                        <strong class="text-dark d-sm-none" style="font-size: 0.92rem; line-height: 1.3;">Butuh Bantuan Selama Proses Pendaftaran?</strong>
                    </div>
                    <div class="small text-secondary" style="line-height: 1.6;">
                        <strong class="text-dark d-none d-sm-block mb-1">Butuh Bantuan Selama Proses Pendaftaran?</strong>
                        <div class="mb-1">• Pendaftaran online dapat dilakukan kapan saja 24 jam sehari.</div>
                        <div class="mb-1">• Bukti Pendaftaran format PDF otomatis diterbitkan setelah konfirmasi submit formulir.</div>
                        <div>• Panitia PPDB siap melayani pertanyaan seputar jadwal observasi dan persyaratan berkas.</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 flex-shrink-0 justify-content-md-end flex-wrap req-action-buttons pt-1 pt-md-0">
                    @php
                        $phone = $settings['contact_phone'] ?? '0711-000-0000';
                        $cleanPhone = preg_replace('/[^0-9+]/', '', (string)$phone);
                        $waNumber = preg_replace('/^0/', '62', $cleanPhone);
                    @endphp
                    @if($waNumber)
                        <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Panitia%20PPDB%20Al-Azhar%20Cairo%20Palembang,%20saya%20ingin%20bertanya%20seputar%20alur%20pendaftaran" target="_blank" class="btn btn-whatsapp rounded-pill fw-semibold shadow-2xs d-inline-flex align-items-center justify-content-center gap-2 text-nowrap">
                            <i class="bi bi-whatsapp wa-btn-icon"></i>
                            <span>Chat WhatsApp</span>
                        </a>
                    @endif
                    <a href="{{ route('registration.check') }}" class="btn btn-outline-secondary btn-req-check rounded-pill fw-semibold shadow-2xs d-inline-flex align-items-center justify-content-center gap-2 text-nowrap bg-white" style="font-size: 0.84rem; padding: 0.48rem 1.15rem;">
                        <i class="bi bi-search"></i>
                        <span>Cek Pendaftaran</span>
                    </a>
                    <a href="{{ route('registration.create') }}" class="shiny-cta shiny-cta-sm text-nowrap">
                        <span>Daftar Sekarang <i class="bi bi-arrow-right"></i></span>
                    </a>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('landing') }}" class="btn btn-sm btn-link text-decoration-none text-muted">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
            </a>
        </div>

    </div>
</section>

@push('head')
<style>
    /* Hero Style (Identik Beranda & Persyaratan) */
    .flow-hero {
        background: linear-gradient(135deg, #240A34 0%, var(--azhar-green-dark, #3A154F) 55%, var(--azhar-green, #6B2D8C) 100%);
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .flow-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle at 15% 20%, rgba(167, 139, 250, 0.18), transparent 40%), radial-gradient(circle at 85% 80%, rgba(255, 255, 255, 0.06), transparent 40%);
        pointer-events: none;
    }

    /* Track Flow Horizontal di Desktop */
    .flow-track-wrapper {
        position: relative;
    }
    .flow-track-line {
        position: absolute;
        top: 20px;
        left: 12%;
        right: 12%;
        height: 3px;
        background: #E9D8FD;
        border-radius: 4px;
        z-index: 1;
        overflow: hidden;
    }
    .flow-track-pulse {
        width: 40%;
        height: 100%;
        background: linear-gradient(90deg, transparent, #9333EA, #C084FC, transparent);
        animation: trackPulse 2.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }
    .flow-track-line-green {
        background: #D1FAE5 !important;
    }
    .flow-track-pulse-green {
        background: linear-gradient(90deg, transparent, #059669, #34D399, transparent) !important;
    }

    @keyframes trackPulse {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(350%); }
    }

    /* Node Lingkaran Nomor pada Track */
    .flow-track-node {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6B2D8C 0%, #9333EA 100%);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.92rem;
        border: 4px solid #FFFFFF;
        box-shadow: 0 0 0 2px #E9D8FD, 0 4px 10px rgba(107, 45, 140, 0.25);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .flow-track-node-green {
        background: linear-gradient(135deg, #10B981 0%, #059669 100%) !important;
        box-shadow: 0 0 0 2px #A7F3D0, 0 4px 10px rgba(16, 185, 129, 0.25) !important;
    }

    /* Card Box di Desktop */
    .flow-node-card {
        padding: 1.35rem 1.25rem !important;
        border-radius: 1.15rem !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    }
    .flow-node-card .flow-card-title {
        font-size: 0.96rem;
        line-height: 1.4;
        min-height: 2.8rem;
        letter-spacing: -0.01em;
    }
    .flow-node-card p {
        font-size: 0.835rem !important;
        line-height: 1.62 !important;
        color: #4B5563 !important;
        margin-bottom: 1.25rem !important;
    }
    .flow-mobile-card {
        padding: 1.35rem 1.25rem !important;
        border-radius: 1.15rem !important;
    }
    .flow-node-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 28px rgba(107, 45, 140, 0.12) !important;
        border-color: #C084FC !important;
        background: #FFFFFF !important;
    }
    .flow-node-card:hover .flow-icon-circle {
        transform: scale(1.1) rotate(5deg);
    }
    .flow-icon-circle {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Transition Connector Bridge */
    .flow-bridge-line {
        position: absolute;
        top: 50%;
        left: 20%;
        right: 20%;
        height: 2px;
        background: dashed 2px #D8B4FE;
        z-index: 1;
        opacity: 0.7;
    }
    .border-purple {
        border-color: #E9D8FD !important;
    }
    .text-purple {
        color: #6B2D8C !important;
    }
    .bg-light-purple {
        background: #F3E8FF !important;
    }
    .animate-bounce-y {
        animation: bounceY 1.8s ease-in-out infinite;
    }
    @keyframes bounceY {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(4px); }
    }

    /* Vertical Timeline Mobile */
    .vertical-timeline {
        position: relative;
    }
    .timeline-trail-line {
        position: absolute;
        top: 20px;
        bottom: 20px;
        left: 17px;
        width: 3px;
        background: linear-gradient(180deg, #9333EA, #C084FC, #E9D8FD);
        border-radius: 4px;
    }
    .timeline-badge {
        position: absolute;
        left: -33px;
        top: 14px;
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #6B2D8C 0%, #9333EA 100%);
        color: #FFFFFF;
        font-size: 0.85rem;
        border: 3px solid #FAF7FC;
        z-index: 2;
        box-shadow: 0 0 0 2px #E9D8FD, 0 4px 8px rgba(107, 45, 140, 0.2);
    }
    @media (min-width: 576px) and (max-width: 991px) {
        .timeline-badge {
            left: -41px;
        }
        .timeline-trail-line {
            left: 21px;
        }
    }

    /* WhatsApp & Action Button Styling */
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

    @media (max-width: 767.98px) {
        .flow-hero {
            padding-top: 2rem !important;
            padding-bottom: 2rem !important;
        }
        .display-6 {
            font-size: 1.6rem;
        }
        .req-action-buttons {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem !important;
        }
        .req-action-buttons .btn-whatsapp,
        .req-action-buttons .btn-req-check {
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
