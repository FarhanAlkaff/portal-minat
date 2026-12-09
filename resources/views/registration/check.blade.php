@extends('layouts.public')
@section('title', 'Cek Status Pendaftaran')

@section('content')
<!-- Background Gradient Animation Container (Aceternity UI) -->
<div class="bga-wrapper position-relative overflow-hidden py-3 py-sm-4 py-md-5" onmousemove="handleBgaMouseMove(event)">
    
    <!-- Hidden SVG Filter for Gooey / Liquid Glass Gradient Effect -->
    <svg class="d-none" aria-hidden="true">
        <defs>
            <filter id="blurMe">
                <feGaussianBlur in="SourceGraphic" stdDeviation="12" result="blur" />
                <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 18 -8" result="goo" />
                <feBlend in="SourceGraphic" in2="goo" />
            </filter>
        </defs>
    </svg>

    <!-- Moving Gradients Canvas -->
    <div class="gradients-container" aria-hidden="true">
        <div class="g-blob g-blob-1"></div>
        <div class="g-blob g-blob-2"></div>
        <div class="g-blob g-blob-3"></div>
        <div class="g-blob g-blob-4"></div>
        <div class="g-blob g-blob-5"></div>
        <div class="g-interactive" id="bgaInteractive"></div>
    </div>

    <!-- Main Content Container (Glassmorphic & Floating above Gradient) -->
    <div class="container position-relative px-3 px-sm-4 pt-1" style="z-index: 10; max-width: 620px;">
        
        <!-- Header Portal (Frosted Glass agar Kontras & Enak Dibaca) -->
        <div class="text-center mb-3 mb-sm-4 p-3 p-sm-4 rounded-4 shadow-sm" style="background: rgba(255, 255, 255, 0.78); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border: 1px solid rgba(255, 255, 255, 0.9);">
            <div class="d-inline-block mb-2" style="background: #F3E8FF; border: 1px solid #D8B4FE; color: #6B2D8C; padding: 0.35rem 1.2rem; transform: skewX(-18deg); border-radius: 4px; font-size: 0.75rem; letter-spacing: 0.05em; font-weight: 700;">
                <span class="d-inline-flex align-items-center gap-2" style="transform: skewX(18deg);">
                    <i class="bi bi-search"></i>
                    <span>PORTAL CEK PENDAFTARAN</span>
                </span>
            </div>
            <h1 class="h3 fw-bold mb-1 text-dark check-main-title" style="font-family: 'Arsenica Antiqua', Georgia, serif;">Cek Status Pendaftaran</h1>
            <p class="mb-0 small px-2 check-subtitle" style="color: #374151 !important; line-height: 1.55;">
                Pantau perkembangan dan unduh bukti pendaftaran calon murid Al-Azhar Cairo Palembang.
            </p>
        </div>

        <!-- Alert Pesan Error jika Tidak Ditemukan atau Akses Dibatasi -->
        @if($error || session('error'))
            <div class="alert alert-danger border-0 rounded-4 shadow-sm p-3 mb-3 d-flex align-items-start gap-2.5 bga-card" style="background: rgba(254, 242, 242, 0.95); backdrop-filter: blur(12px);">
                <i class="bi bi-shield-lock-fill fs-5 flex-shrink-0 text-danger mt-0.5"></i>
                <div class="small">
                    <strong class="text-danger d-block mb-0.5">{{ session('error') ? 'Verifikasi Keamanan Diperlukan' : 'Pencarian Belum Ditemukan' }}</strong>
                    <div class="text-dark">{{ $error ?: session('error') }}</div>
                </div>
            </div>
        @endif

        <!-- Hasil jika Ditemukan Lebih dari 1 Murid yang Cocok -->
        @if(isset($matches) && $matches->isNotEmpty())
            <div class="card border-0 rounded-4 shadow-sm p-3.5 p-sm-4 mb-3 bga-card" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(14px); border: 1.5px solid rgba(233, 216, 253, 0.9) !important;">
                <h5 class="fw-bold text-dark mb-1" style="font-size: 1rem;">Ditemukan {{ $matches->count() }} Data Calon Murid</h5>
                <p class="text-muted small mb-3" style="font-size: 0.82rem;">Silakan pilih data ananda yang sesuai di bawah ini:</p>

                <div class="d-flex flex-column gap-2">
                    @foreach($matches as $m)
                        <div class="p-2.5 p-sm-3 rounded-3 border d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2" style="background: #FAF8FD; border-color: #E9D8FD !important;">
                            <div>
                                <div class="fw-bold text-dark" style="font-size: 0.92rem;">{{ $m->full_name }}</div>
                                <div class="text-muted small d-flex flex-wrap align-items-center gap-1.5 mt-0.5" style="font-size: 0.78rem;">
                                    <span class="badge bg-light text-dark border">{{ $m->grade?->code ?? 'Grade' }}</span>
                                    <span>TA {{ $m->academicYear?->name ?? '-' }}</span>
                                    <span>•</span>
                                    <span>{{ $m->campus?->name ?? '-' }}</span>
                                    <span>•</span>
                                    <span class="status-pill status-{{ Str::slug($m->status) }} py-0.5 px-2">{{ $m->status }}</span>
                                </div>
                            </div>
                            @php
                                $btnUrl = route('registration.result', $m->registration_number);
                                $btnLabel = 'Lihat Bukti';
                                if (request('redirect_to') === 'porsis' && $m->status === 'Diterima') {
                                    $btnUrl = route('porsis.form', $m->registration_number);
                                    $btnLabel = 'Lengkapi PORSIS';
                                } elseif (request('redirect_to') === 'porsis_show' && $m->status === 'Diterima') {
                                    $btnUrl = route('porsis.show', $m->registration_number);
                                    $btnLabel = 'Biodata PORSIS';
                                }
                            @endphp
                            <a href="{{ $btnUrl }}" class="btn btn-sm btn-azhar rounded-pill px-3 py-1.5 flex-shrink-0 text-center" style="font-size: 0.8rem;">
                                {{ $btnLabel }} <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Formulir Pencarian Cek Pendaftaran (Single Unified Frosted Glass Card) -->
        <div class="card border-0 rounded-4 shadow-sm check-form-card bga-card mb-3" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1.5px solid rgba(233, 216, 253, 0.9) !important; box-shadow: 0 16px 36px rgba(107, 45, 140, 0.08) !important;">
            
            <!-- Callout Bantuan Ringkas: Lupa Nomor / Pendaftar Aplikasi Lama -->
            <div class="p-3 rounded-3 mb-4 d-flex align-items-start gap-3 check-callout" style="background: #FAF5FF; border: 1px solid #E9D8FD;">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 callout-icon-box" style="width: 32px; height: 32px; background: #E9D8FD; color: #6B2D8C; font-size: 1rem;">
                    <i class="bi bi-lightbulb-fill"></i>
                </div>
                <div class="small flex-grow-1" style="font-size: 0.82rem; line-height: 1.5; color: #4B5563;">
                    <strong class="text-dark d-block mb-1 callout-title" style="font-size: 0.86rem;">Pendaftar Aplikasi Lama atau Lupa Nomor?</strong>
                    <span>Cukup isi <strong>Nama Lengkap / Panggilan</strong> dan <strong>Tanggal Lahir</strong> ananda.</span>
                    <div class="text-muted mt-2 pt-2 border-top d-none d-sm-flex align-items-start gap-2" style="font-size: 0.76rem; border-color: rgba(233, 216, 253, 0.75) !important;">
                        <i class="bi bi-info-circle-fill text-purple flex-shrink-0 mt-1"></i>
                        <span>No. urut telah disesuaikan berurutan rapi dan data duplikat dibersihkan otomatis.</span>
                    </div>
                </div>
            </div>

            <!-- Form Body -->
            <form method="POST" action="{{ route('registration.check') }}">
                @csrf
                @if(request('redirect_to'))
                    <input type="hidden" name="redirect_to" value="{{ request('redirect_to') }}">
                @endif

                <!-- Input 1: Nama Anak atau No Registrasi -->
                <div class="mb-3 mb-sm-3.5">
                    <label class="form-label fw-bold text-dark mb-1 field-label">
                        <i class="bi bi-person-fill text-purple me-1"></i> Nama Calon Murid / No. Pendaftaran <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted px-2.5 px-sm-3">
                            <i class="bi bi-search"></i>
                        </span>
                        <input 
                            type="text" 
                            name="registration_number" 
                            class="form-control border-start-0 py-2 py-sm-2.5 field-input" 
                            required 
                            value="{{ old('registration_number', request('number')) }}" 
                            placeholder="Nama Lengkap / No. Pendaftaran" 
                            data-testid="cek-input-number"
                            autocomplete="off"
                        >
                    </div>
                    <div class="form-text text-muted small mt-1 field-hint" style="font-size: 0.76rem; line-height: 1.4;">
                        <i class="bi bi-check2-circle text-purple"></i> Gunakan Nama Lengkap, Nama Panggilan, No. WhatsApp, atau No. Pendaftaran.
                    </div>
                </div>

                <!-- Input 2: Tanggal Lahir (Kunci Verifikasi Keamanan) -->
                <div class="mb-4">
                    <label class="form-label fw-bold text-dark mb-1 field-label">
                        <i class="bi bi-calendar-event-fill text-purple me-1"></i> Tanggal Lahir Calon Murid <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted px-2.5 px-sm-3">
                            <i class="bi bi-calendar-date"></i>
                        </span>
                        <input 
                            type="date" 
                            name="birth_date" 
                            class="form-control border-start-0 py-2 py-sm-2.5 field-input" 
                            required 
                            value="{{ old('birth_date') }}" 
                            data-testid="cek-input-birth-date"
                        >
                    </div>
                    <div class="form-text text-muted small mt-1 field-hint" style="font-size: 0.76rem; line-height: 1.4;">
                        <i class="bi bi-shield-lock-fill text-purple"></i> Tanggal lahir digunakan sebagai verifikasi keamanan data calon murid.
                    </div>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="btn btn-azhar w-100 py-2 py-sm-3 rounded-pill fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2 bga-btn-submit" data-testid="cek-submit">
                    <i class="bi bi-search fs-6"></i>
                    <span>Cek Pendaftaran Sekarang</span>
                </button>
            </form>
        </div>

        <!-- Bantuan Kontak Jika Kesulitan (Frosted Card agar Rapi & Kontras) -->
        <div class="text-center mt-3 mb-2 p-3 rounded-4 shadow-sm check-footer-help" style="background: rgba(255, 255, 255, 0.86); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(233, 216, 253, 0.9);">
            @php
                $phone = \App\Models\InformationSetting::get('contact_phone');
                $cleanPhone = preg_replace('/[^0-9+]/', '', (string)$phone);
            @endphp
            <p class="mb-2 text-dark fw-semibold help-text" style="font-size: 0.84rem;">
                Mengalami kendala mencari data pendaftaran ananda?
            </p>
            @if($phone)
                <div class="d-flex justify-content-center">
                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', $cleanPhone) }}" target="_blank" class="btn btn-sm btn-success rounded-pill px-4 py-2 shadow-sm text-white fw-semibold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap wa-contact-btn" style="font-size: 0.82rem; max-width: 100%;">
                        <i class="bi bi-whatsapp fs-6 flex-shrink-0"></i>
                        <span class="d-none d-sm-inline">Hubungi Panitia PMB Al-Azhar Cairo (WhatsApp)</span>
                        <span class="d-inline d-sm-none">Hubungi Panitia PPDB (WhatsApp)</span>
                    </a>
                </div>
            @else
                <span class="text-muted" style="font-size: 0.8rem;">Silakan hubungi pihak sekolah atau datang langsung ke kampus.</span>
            @endif
        </div>

    </div>
</div>

@push('head')
<style>
    /* CSS Variables for Aceternity Background Gradient Animation */
    :root {
        --gradient-background-start: #FAF5FF;
        --gradient-background-end: #F5EEFA;
        --first-color: 242, 0, 137;      /* Vivid Magenta */
        --second-color: 209, 0, 209;     /* Deep Fuchsia */
        --third-color: 161, 0, 242;      /* Neon Violet */
        --fourth-color: 45, 0, 247;      /* Electric Indigo */
        --fifth-color: 242, 0, 137;      /* Vivid Magenta */
        --pointer-color: 209, 0, 209;    /* Pointer Glow */
        --size: 70%;
        --blending-value: hard-light;
    }

    .bga-wrapper {
        min-height: calc(100vh - 80px);
        background: linear-gradient(40deg, var(--gradient-background-start), var(--gradient-background-end));
    }

    /* Gradients Canvas with SVG Filter */
    .gradients-container {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        filter: url(#blurMe) blur(40px);
        pointer-events: none;
        z-index: 1;
        opacity: 0.65;
    }

    /* Safari Fallback */
    @supports (-webkit-hyphens:none) {
        .gradients-container {
            filter: blur(60px);
        }
    }

    /* 5 Moving Gradient Blobs */
    .g-blob {
        position: absolute;
        width: var(--size);
        height: var(--size);
        mix-blend-mode: var(--blending-value);
        border-radius: 50%;
    }

    .g-blob-1 {
        top: calc(50% - var(--size) / 2);
        left: calc(50% - var(--size) / 2);
        background: radial-gradient(circle at center, rgba(var(--first-color), 0.85) 0%, rgba(var(--first-color), 0) 50%) no-repeat;
        transform-origin: center center;
        animation: moveVertical 30s ease infinite;
        opacity: 0.9;
    }

    .g-blob-2 {
        top: calc(50% - var(--size) / 2);
        left: calc(50% - var(--size) / 2);
        background: radial-gradient(circle at center, rgba(var(--second-color), 0.85) 0%, rgba(var(--second-color), 0) 50%) no-repeat;
        transform-origin: calc(50% - 400px);
        animation: moveInCircle 20s reverse infinite;
        opacity: 0.9;
    }

    .g-blob-3 {
        top: calc(50% - var(--size) / 2);
        left: calc(50% - var(--size) / 2);
        background: radial-gradient(circle at center, rgba(var(--third-color), 0.85) 0%, rgba(var(--third-color), 0) 50%) no-repeat;
        transform-origin: calc(50% + 400px);
        animation: moveInCircle 40s linear infinite;
        opacity: 0.9;
    }

    .g-blob-4 {
        top: calc(50% - var(--size) / 2);
        left: calc(50% - var(--size) / 2);
        background: radial-gradient(circle at center, rgba(var(--fourth-color), 0.75) 0%, rgba(var(--fourth-color), 0) 50%) no-repeat;
        transform-origin: calc(50% - 200px);
        animation: moveHorizontal 40s ease infinite;
        opacity: 0.7;
    }

    .g-blob-5 {
        top: calc(50% - var(--size) / 2);
        left: calc(50% - var(--size) / 2);
        background: radial-gradient(circle at center, rgba(var(--fifth-color), 0.85) 0%, rgba(var(--fifth-color), 0) 50%) no-repeat;
        transform-origin: calc(50% - 800px) calc(50% + 800px);
        animation: moveInCircle 20s ease infinite;
        opacity: 0.9;
    }

    /* Interactive Cursor Follower */
    .g-interactive {
        position: absolute;
        width: 100%;
        height: 100%;
        top: -50%;
        left: -50%;
        background: radial-gradient(circle at center, rgba(var(--pointer-color), 0.85) 0%, rgba(var(--pointer-color), 0) 50%) no-repeat;
        mix-blend-mode: var(--blending-value);
        opacity: 0.75;
        pointer-events: none;
        will-change: transform;
    }

    /* Aceternity UI Keyframes */
    @keyframes moveHorizontal {
        0% { transform: translateX(-50%) translateY(-10%); }
        50% { transform: translateX(50%) translateY(10%); }
        100% { transform: translateX(-50%) translateY(-10%); }
    }

    @keyframes moveInCircle {
        0% { transform: rotate(0deg); }
        50% { transform: rotate(180deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes moveVertical {
        0% { transform: translateY(-50%); }
        50% { transform: translateY(50%); }
        100% { transform: translateY(-50%); }
    }

    /* Card & Form Desktop Styling */
    .check-form-card {
        padding: 2.25rem 2.25rem;
    }
    .check-main-title {
        font-size: 1.65rem;
    }
    .check-subtitle {
        font-size: 0.88rem;
    }
    .field-label {
        font-size: 0.9rem;
    }
    .field-input {
        font-size: 0.9rem;
    }
    .bga-btn-submit {
        font-size: 0.95rem;
        background: linear-gradient(135deg, #6B2D8C 0%, #9333EA 100%) !important;
        border: none !important;
        transition: all 0.25s ease;
    }
    .bga-btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(107, 45, 140, 0.3) !important;
    }

    .text-purple {
        color: #6B2D8C !important;
    }
    .shadow-xs {
        box-shadow: 0 2px 10px rgba(107, 45, 140, 0.04);
    }
    .input-group-text {
        border-color: #DEE2E6;
    }
    .form-control:focus {
        border-color: #C084FC;
        box-shadow: 0 0 0 0.25rem rgba(147, 51, 234, 0.15);
    }

    /* Mobile Responsive Optimizations (Handphone) */
    @media (max-width: 576px) {
        .bga-wrapper {
            padding-top: 0.85rem !important;
            padding-bottom: 2rem !important;
        }
        .container {
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }
        .check-form-card {
            padding: 1.35rem 1.25rem !important;
            border-radius: 1.25rem !important;
            border: 1px solid rgba(233, 216, 253, 0.85) !important;
            box-shadow: 0 12px 32px -4px rgba(107, 45, 140, 0.10) !important;
        }
        .check-main-title {
            font-size: 1.35rem !important;
            letter-spacing: -0.01em;
            margin-bottom: 0.35rem !important;
        }
        .check-subtitle {
            font-size: 0.82rem !important;
            line-height: 1.45;
        }
        .check-callout {
            padding: 0.8rem 0.9rem !important;
            margin-bottom: 1.15rem !important;
            border-radius: 0.85rem !important;
            background: #FAF5FF !important;
            border: 1px solid #E9D8FD !important;
        }
        .callout-icon-box {
            width: 26px !important;
            height: 26px !important;
            font-size: 0.88rem !important;
        }
        .callout-title {
            font-size: 0.83rem !important;
            color: #1E293B !important;
        }
        .field-label {
            font-size: 0.83rem !important;
            font-weight: 600 !important;
            color: #1E293B !important;
            margin-bottom: 0.35rem !important;
        }
        .input-group {
            border-radius: 0.7rem !important;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
            transition: box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .input-group-text {
            background-color: #F8FAFC !important;
            border-color: #E2E8F0 !important;
            color: #8B5CF6 !important;
            padding-left: 0.85rem !important;
            padding-right: 0.65rem !important;
            font-size: 0.88rem !important;
            height: 44px;
        }
        .field-input {
            border-color: #E2E8F0 !important;
            font-size: 0.88rem !important;
            height: 44px;
            color: #1E293B !important;
            padding-left: 0.5rem !important;
        }
        .field-input::placeholder {
            color: #94A3B8 !important;
            font-size: 0.84rem !important;
        }
        .field-input:focus {
            box-shadow: none !important;
        }
        .input-group:focus-within {
            box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.15) !important;
        }
        .input-group:focus-within .input-group-text,
        .input-group:focus-within .field-input {
            border-color: #C084FC !important;
        }
        .field-hint {
            font-size: 0.74rem !important;
            color: #64748B !important;
            margin-top: 0.35rem !important;
            line-height: 1.35 !important;
        }
        .bga-btn-submit {
            font-size: 0.9rem !important;
            height: 46px;
            letter-spacing: 0.01em;
            box-shadow: 0 6px 18px rgba(107, 45, 140, 0.22) !important;
            margin-top: 0.25rem !important;
        }
        .check-footer-help {
            margin-top: 1.15rem !important;
        }
        .help-text {
            font-size: 0.78rem !important;
            color: #475569 !important;
        }
        .wa-contact-btn {
            font-size: 0.78rem !important;
            padding: 0.45rem 1rem !important;
            box-shadow: 0 2px 8px rgba(107, 45, 140, 0.06) !important;
        }

        /* Mobile Gradient Animation tuning */
        :root {
            --size: 110%;
        }
        .g-blob-2 {
            transform-origin: calc(50% - 100px) !important;
        }
        .g-blob-3 {
            transform-origin: calc(50% + 100px) !important;
        }
        .g-blob-4 {
            transform-origin: calc(50% - 80px) !important;
        }
        .g-blob-5 {
            transform-origin: calc(50% - 120px) calc(50% + 120px) !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Smooth Interactive Mouse Movement for Background Gradient Animation
    let curX = 0;
    let curY = 0;
    let tgX = 0;
    let tgY = 0;
    const interactiveEl = document.getElementById('bgaInteractive');

    function handleBgaMouseMove(event) {
        if (!interactiveEl) return;
        const rect = interactiveEl.getBoundingClientRect();
        tgX = event.clientX - rect.left;
        tgY = event.clientY - rect.top;
    }

    function animateMovement() {
        if (interactiveEl) {
            curX += (tgX - curX) / 20;
            curY += (tgY - curY) / 20;
            interactiveEl.style.transform = `translate(${Math.round(curX)}px, ${Math.round(curY)}px)`;
        }
        requestAnimationFrame(animateMovement);
    }

    // Start Animation Loop
    requestAnimationFrame(animateMovement);
</script>
@endpush
@endsection
