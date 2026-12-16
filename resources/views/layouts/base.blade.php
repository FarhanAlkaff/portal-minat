<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PORMIN') · Al-Azhar Cairo Palembang</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root{
            /* Kombinasi Ungu Elegan & Modern (Tanpa Kuning/Emas) */
            --azhar-green:#6B2D8C;         /* Ungu Utama (Deep Violet) */
            --azhar-green-dark:#3A154F;    /* Ungu Gelap Mewah (Plum Dark) */
            --azhar-gold:#A78BFA;          /* Aksen Ungu Pastel Cerah (Lavender) pengganti emas */
            --azhar-cream:#F8F6FB;         /* Background Putih Bersih bernuansa ungu sangat lembut */
            --azhar-ink:#1F1626;           /* Teks Gelap Kontras Tinggi & Nyaman */
        }
        html,body{font-family:'Instrument Sans',system-ui,sans-serif;color:var(--azhar-ink);background:var(--azhar-cream);}
        /* Penyesuaian skala compact otomatis untuk layar laptop (992px - 1480px) */
        @media (min-width: 992px) and (max-width: 1279.98px) {
            html { font-size: 13.5px; }
            .sidebar { width: 220px !important; min-width: 220px !important; }
        }
        @media (min-width: 1280px) and (max-width: 1480px) {
            html { font-size: 14.5px; }
            .sidebar { width: 236px !important; min-width: 236px !important; }
        }
        h1,h2,h3,.display-1,.display-2,.display-3,.display-4,.display-5,.display-6,.hero-title{font-family:'Arsenica Antiqua', Georgia, serif;letter-spacing:-.02em;}
        a{color:var(--azhar-green);}
        
        .navbar-azhar{background:linear-gradient(90deg,var(--azhar-green-dark),var(--azhar-green));}
        .navbar-azhar .navbar-brand,.navbar-azhar .nav-link{color:#ffffff !important;}
        .navbar-azhar .nav-link:hover{color:#E9D8FD !important;}
        
        .brand-mark{width:44px;height:44px;background:#9333EA;color:#ffffff;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-family:'Arsenica Antiqua', Georgia, serif;font-size:1.35rem;}
        
        .btn-azhar{background:var(--azhar-green);color:#fff;border:none;font-weight:600;}
        .btn-azhar:hover{background:var(--azhar-green-dark);color:#fff;}
        .btn-outline-azhar{background:transparent;color:var(--azhar-green);border:1.5px solid var(--azhar-green);font-weight:600;}
        .btn-outline-azhar:hover{background:var(--azhar-green);color:#fff;}
        
        /* Tombol Aksen Utama (Putih bersih/terang agar kontras dan elegan di atas ungu) */
        .btn-gold{background:#ffffff;color:var(--azhar-green-dark);border:none;font-weight:700;}
        .btn-gold:hover{background:#F3E8FF;color:var(--azhar-green-dark);}
        
        /* Hero Section Ungu Mewah & Elegan */
        .hero{background:linear-gradient(135deg,#240A34 0%,var(--azhar-green-dark) 55%,var(--azhar-green) 100%);color:#fff;position:relative;overflow:hidden;}
        .hero::after{content:"";position:absolute;inset:0;background-image:radial-gradient(circle at 15% 20%, rgba(167,139,250,.18), transparent 40%),radial-gradient(circle at 85% 80%, rgba(255,255,255,.06), transparent 40%);}
        .hero-inner{position:relative;z-index:2;}
        
        .grade-card{border:1px solid #E9D8FD;border-radius:16px;background:#fff;transition:all .2s ease;height:100%;}
        .grade-card:hover{transform:translateY(-4px);box-shadow:0 12px 28px rgba(107,45,140,.15);border-color:#9333EA;}
        .grade-badge{width:56px;height:56px;border-radius:14px;background:#F3E8FF;color:var(--azhar-green-dark);display:flex;align-items:center;justify-content:center;font-weight:700;font-family:'Arsenica Antiqua', Georgia, serif;font-size:1.15rem;border:1px solid #E9D8FD;}
        
        .section-title{font-family:'Arsenica Antiqua', Georgia, serif;font-weight:700;letter-spacing:-.02em;}
        .footer{background:var(--azhar-green-dark);color:#E9D8FD;}
        .form-label{font-weight:600;color:var(--azhar-green-dark);}
        .required::after{content:" *";color:#E056FD;}
        
        .status-pill{padding:.3rem .75rem;border-radius:999px;font-size:.76rem;font-weight:600;letter-spacing:.02em;display:inline-block;white-space:nowrap;}
        .status-terdaftar{background:#F3E8FF;color:#6B2D8C;}
        .status-menunggu,.status-menunggu-validasi{background:#FEF3C7;color:#92400E;}
        .status-lolos,.status-lolos-administrasi{background:#E0E7FF;color:#3730A3;}
        .status-layak,.status-layak-observasi{background:#CCFBF1;color:#0F766E;}
        .status-dipanggil,.status-dipanggil-observasi{background:#FCE7F3;color:#9D174D;}
        .status-observasi-selesai,.status-lulus-observasi{background:#DCFCE7;color:#166534;}
        .status-diterima{background:#6B2D8C;color:#fff;}
        .status-ditolak,.status-tidak,.status-tidak-lolos-administrasi,.status-tidak-lulus-observasi{background:#FEE2E2;color:#991B1B;}
        
        .sidebar{background:linear-gradient(180deg,#240835 0%,#150221 100%);width:270px;min-width:270px;min-height:100vh;position:sticky;top:0;max-height:100vh;overflow-y:auto;overflow-x:hidden;color:#E9D8FD;border-right:1px solid rgba(233,216,253,0.12);transition:width .24s cubic-bezier(0.4,0,0.2,1),min-width .24s cubic-bezier(0.4,0,0.2,1),margin-left .24s cubic-bezier(0.4,0,0.2,1);z-index:1040;}
        .sidebar .nav-link-item{color:#D8B4FE;text-decoration:none;display:flex;align-items:center;padding:.65rem .9rem;border-radius:10px;font-weight:500;font-size:.9rem;transition:all .18s ease;white-space:nowrap;}
        .sidebar .nav-link-item:hover{background:rgba(167,139,250,.15);color:#fff;transform:translateX(3px);}
        .sidebar .nav-link-item.active{background:linear-gradient(90deg,rgba(147,51,234,.45),rgba(147,51,234,.2));color:#fff;border-left:3.5px solid #C084FC;font-weight:600;}
        .sidebar a{color:#E9D8FD;text-decoration:none;}

        /* Desktop Mini-Sidebar Collapse */
        @media (min-width:992px){
            .sidebar.is-collapsed{width:76px !important;min-width:76px !important;padding-left:.5rem !important;padding-right:.5rem !important;}
            .sidebar.is-collapsed .sidebar-hide-on-collapse{display:none !important;}
            .sidebar.is-collapsed .nav-link-item{justify-content:center !important;padding:.7rem 0 !important;text-align:center;}
            .sidebar.is-collapsed .nav-link-item i{margin-right:0 !important;font-size:1.25rem;}
            .sidebar.is-collapsed .brand-wrap{justify-content:center !important;flex-direction:column !important;gap:.4rem !important;}
            .sidebar.is-collapsed .user-info-wrap{display:none !important;}
            .sidebar.is-collapsed .user-card-wrap{justify-content:center !important;padding:.3rem !important;}
            .sidebar.is-collapsed #sidebarToggleInsideBtn i{transform:rotate(180deg);}
        }

        .sidebar-backdrop{display:none;position:fixed;inset:0;background:rgba(15,6,23,0.55);backdrop-filter:blur(3px);z-index:1030;}
        .sidebar-backdrop.show{display:block;}

        /* Mobile Drawer */
        @media (max-width:991.98px){
            .sidebar{position:fixed;left:0;top:0;bottom:0;margin-left:-270px;box-shadow:0 0 50px rgba(0,0,0,0.5);}
            .sidebar.is-open{margin-left:0 !important;}
        }

        .admin-main{background:#F8FAFD;min-height:100vh;transition:all .24s ease;}
        .admin-topbar{background:#fff;border-bottom:1px solid #EBE6F3;}
        .admin-card{background:#fff;border-radius:16px;border:1px solid #ECE7F5;box-shadow:0 4px 20px rgba(107,45,140,.04);transition:transform .2s ease,box-shadow .2s ease;}
        .admin-card:hover{box-shadow:0 8px 28px rgba(107,45,140,.08);}

        .kpi-card{background:#fff;border-radius:16px;border:1px solid #ECE7F5;padding:1.25rem;transition:all .2s ease;box-shadow:0 2px 12px rgba(107,45,140,.04);}
        .kpi-card:hover{transform:translateY(-3px);box-shadow:0 10px 24px rgba(107,45,140,.12);border-color:#D8B4FE;}
        .kpi-card .kpi-num{font-family:'Arsenica Antiqua', Georgia, serif;font-size:2.25rem;font-weight:700;color:var(--azhar-green-dark);line-height:1.1;}
        .kpi-icon-wrap{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;}
        
        .timeline{border-left:2px solid #9333EA;padding-left:1rem;}
        .timeline-item{position:relative;padding-bottom:.9rem;}
        .timeline-item::before{content:"";position:absolute;left:-1.4rem;top:.35rem;width:.8rem;height:.8rem;background:#9333EA;border-radius:50%;}
        .table-vcenter td,.table-vcenter th{vertical-align:middle;}
        .progress-slim{height:8px;border-radius:999px;background:#EDE9FE;}

        /* Pagination Styling (Bootstrap 5) */
        .pagination {
            margin-bottom: 0;
            gap: 0.25rem;
        }
        .page-item .page-link {
            color: var(--azhar-green-dark);
            border-radius: 8px !important;
            border: 1px solid #E5DEEE;
            padding: 0.4rem 0.75rem;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.15s ease;
        }
        .page-item .page-link:hover {
            background: #F3E8FF;
            color: var(--azhar-green);
            border-color: #D8B4FE;
        }
        .page-item.active .page-link {
            background: var(--azhar-green) !important;
            border-color: var(--azhar-green) !important;
            color: #ffffff !important;
            font-weight: 700;
        }
        .page-item.disabled .page-link {
            color: #9CA3AF;
            background: #F9FAFB;
            border-color: #E5E7EB;
        }

        /* Global MorphingInfinity Loading Overlay (Full Frosted Glass) */
        #porminGlobalLoader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(248, 246, 251, 0.42);
            backdrop-filter: blur(16px) saturate(160%);
            -webkit-backdrop-filter: blur(16px) saturate(160%);
            opacity: 0;
            transition: opacity 0.2s ease;
        }
        #porminGlobalLoader.is-visible {
            display: flex;
            opacity: 1;
        }
        .pormin-loader-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.45rem;
        }

        /* ShinyButton CTA (Disesuaikan dengan Tema Ungu Al-Azhar Cairo) */
        @property --gradient-angle {
            syntax: "<angle>";
            initial-value: 0deg;
            inherits: false;
        }
        @property --gradient-angle-offset {
            syntax: "<angle>";
            initial-value: 0deg;
            inherits: false;
        }
        @property --gradient-percent {
            syntax: "<percentage>";
            initial-value: 5%;
            inherits: false;
        }
        @property --gradient-shine {
            syntax: "<color>";
            initial-value: #E9D8FD;
            inherits: false;
        }

        .shiny-cta {
            --shiny-cta-bg: #3A154F;
            --shiny-cta-bg-subtle: #6B2D8C;
            --shiny-cta-fg: #FFFFFF;
            --shiny-cta-highlight: #A855F7;
            --shiny-cta-highlight-subtle: #E9D8FD;
            --animation: gradient-angle linear infinite;
            --duration: 3s;
            --shadow-size: 2px;
            --transition: 800ms cubic-bezier(0.25, 1, 0.5, 1);

            isolation: isolate;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            outline-offset: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
            padding: 0.72rem 1.65rem;
            font-size: 0.94rem;
            line-height: 1.2;
            font-weight: 600;
            border: 1px solid transparent;
            border-radius: 360px;
            color: var(--shiny-cta-fg) !important;
            background: linear-gradient(var(--shiny-cta-bg), var(--shiny-cta-bg)) padding-box,
                conic-gradient(
                    from calc(var(--gradient-angle) - var(--gradient-angle-offset)),
                    transparent,
                    var(--shiny-cta-highlight) var(--gradient-percent),
                    var(--gradient-shine) calc(var(--gradient-percent) * 2),
                    var(--shiny-cta-highlight) calc(var(--gradient-percent) * 3),
                    transparent calc(var(--gradient-percent) * 4)
                ) border-box;
            box-shadow: inset 0 0 0 1px var(--shiny-cta-bg-subtle), 0 6px 20px rgba(107, 45, 140, 0.25);
            transition: var(--transition);
            transition-property: --gradient-angle-offset, --gradient-percent, --gradient-shine, transform;
        }
        .shiny-cta.shiny-cta-sm {
            padding: 0.52rem 1.25rem;
            font-size: 0.84rem;
        }
        .shiny-cta.shiny-cta-lg {
            padding: 0.88rem 1.95rem;
            font-size: 1.05rem;
        }
        .shiny-cta::before,
        .shiny-cta::after,
        .shiny-cta > span::before {
            content: "";
            pointer-events: none;
            position: absolute;
            inset-inline-start: 50%;
            inset-block-start: 50%;
            translate: -50% -50%;
            z-index: -1;
        }
        .shiny-cta:active {
            translate: 0 1px;
        }
        .shiny-cta::before {
            --size: calc(100% - var(--shadow-size) * 3);
            --position: 2px;
            --space: calc(var(--position) * 2);
            width: var(--size);
            height: var(--size);
            background: radial-gradient(
                circle at var(--position) var(--position),
                #ffffff calc(var(--position) / 4),
                transparent 0
            ) padding-box;
            background-size: var(--space) var(--space);
            background-repeat: space;
            mask-image: conic-gradient(
                from calc(var(--gradient-angle) + 45deg),
                black,
                transparent 10% 90%,
                black
            );
            border-radius: inherit;
            opacity: 0.38;
            z-index: -1;
        }
        .shiny-cta::after {
            --animation: shimmer linear infinite;
            width: 100%;
            aspect-ratio: 1;
            background: linear-gradient(
                -50deg,
                transparent,
                var(--shiny-cta-highlight),
                transparent
            );
            mask-image: radial-gradient(circle at bottom, transparent 40%, black);
            opacity: 0.55;
        }
        .shiny-cta > span {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
        }
        .shiny-cta > span::before {
            --size: calc(100% + 1rem);
            width: var(--size);
            height: var(--size);
            box-shadow: inset 0 -1ex 2rem 4px var(--shiny-cta-highlight);
            opacity: 0;
            transition: opacity var(--transition);
            animation: calc(var(--duration) * 1.5) breathe linear infinite;
        }
        .shiny-cta,
        .shiny-cta::before,
        .shiny-cta::after {
            animation: var(--animation) var(--duration),
                var(--animation) calc(var(--duration) / 0.4) reverse paused;
            animation-composition: add;
        }
        .shiny-cta:is(:hover, :focus-visible) {
            --gradient-percent: 20%;
            --gradient-angle-offset: 95deg;
            --gradient-shine: var(--shiny-cta-highlight-subtle);
            color: #FFFFFF !important;
        }
        .shiny-cta:is(:hover, :focus-visible),
        .shiny-cta:is(:hover, :focus-visible)::before,
        .shiny-cta:is(:hover, :focus-visible)::after {
            animation-play-state: running;
        }
        .shiny-cta:is(:hover, :focus-visible) > span::before {
            opacity: 1;
        }
        @keyframes gradient-angle {
            to { --gradient-angle: 360deg; }
        }
        @keyframes shimmer {
            to { rotate: 360deg; }
        }
        @keyframes breathe {
            from, to { scale: 1; }
            50% { scale: 1.2; }
        }

        /* DashButton CTA (Berbeda warna dengan ShinyButton Daftar Sekarang) */
        @keyframes dash-march {
            to {
                stroke-dashoffset: -8;
            }
        }
        .dash-cta {
            --dash-color: #E9D8FD;
            position: relative;
            isolation: isolate;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            border-radius: 9999px;
            padding: 0.88rem 1.85rem;
            font-size: 1.05rem;
            line-height: 1.2;
            font-weight: 600;
            text-decoration: none !important;
            background: rgba(255, 255, 255, 0.94);
            color: #3A154F !important;
            border: 1px solid transparent;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.14);
            transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
        }
        .dash-cta:hover,
        .dash-cta:focus-visible {
            background: transparent;
            color: #FFFFFF !important;
            box-shadow: none;
            outline: none;
        }
        .dash-cta-outline {
            pointer-events: none;
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: visible;
            color: var(--dash-color);
            opacity: 0;
            transition: opacity 0.2s ease;
        }
        .dash-cta:hover .dash-cta-outline,
        .dash-cta:focus-visible .dash-cta-outline {
            opacity: 1;
        }
        .dash-cta-outline rect {
            animation: dash-march 0.45s linear infinite;
            animation-play-state: paused;
        }
        .dash-cta:hover .dash-cta-outline rect,
        .dash-cta:focus-visible .dash-cta-outline rect {
            animation-play-state: running;
        }
        .dash-cta i {
            display: inline-block;
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .dash-cta:hover i,
        .dash-cta:focus-visible i {
            transform: scale(1.28) rotate(-8deg);
        }
        @media (prefers-reduced-motion: reduce) {
            .dash-cta-outline { transition: none; }
            .dash-cta-outline rect { animation: none; }
            .dash-cta i { transition: none; }
            .dash-cta:hover i, .dash-cta:focus-visible i { transform: none; }
        }
    </style>
    @stack('head')
</head>
<body>
<!-- Global Loading Overlay (MorphingInfinity) -->
<div id="porminGlobalLoader" role="status" aria-live="polite" aria-label="Memuat">
    <div class="pormin-loader-content">
        <svg viewBox="0 0 24 24" fill="none" stroke="#6B2D8C" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="width: 76px; height: 76px; filter: drop-shadow(0 4px 14px rgba(107, 45, 140, 0.22));">
            <path id="porminMorphPath" d="M 12 12 C 14 8.5 19 8.5 19 12 C 19 15.5 14 15.5 12 12 C 10 8.5 5 8.5 5 12 C 5 15.5 10 15.5 12 12 Z" />
        </svg>
        <span class="small fw-bold" style="color: #3A154F; letter-spacing: 0.04em; text-shadow: 0 1px 8px rgba(255, 255, 255, 0.85);">Memuat...</span>
    </div>
</div>

@yield('body')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    window._token = document.querySelector('meta[name=csrf-token]').content;

    (function () {
        const loader = document.getElementById('porminGlobalLoader');
        const morphPath = document.getElementById('porminMorphPath');
        let hideTimer = null;
        let rafId = null;
        let animStart = null;

        // Exact coordinates from MorphingInfinity (circleA -> infinity -> circleB -> infinity -> circleA)
        const keyframes = [
            [12, 8, 14.21, 8, 16, 9.79, 16, 12, 16, 14.21, 14.21, 16, 12, 16, 9.79, 16, 8, 14.21, 8, 12, 8, 9.79, 9.79, 8, 12, 8],
            [12, 12, 14, 8.5, 19, 8.5, 19, 12, 19, 15.5, 14, 15.5, 12, 12, 10, 8.5, 5, 8.5, 5, 12, 5, 15.5, 10, 15.5, 12, 12],
            [12, 16, 14.21, 16, 16, 14.21, 16, 12, 16, 9.79, 14.21, 8, 12, 8, 9.79, 8, 8, 9.79, 8, 12, 8, 14.21, 9.79, 16, 12, 16],
            [12, 12, 14, 8.5, 19, 8.5, 19, 12, 19, 15.5, 14, 15.5, 12, 12, 10, 8.5, 5, 8.5, 5, 12, 5, 15.5, 10, 15.5, 12, 12],
            [12, 8, 14.21, 8, 16, 9.79, 16, 12, 16, 14.21, 14.21, 16, 12, 16, 9.79, 16, 8, 14.21, 8, 12, 8, 9.79, 9.79, 8, 12, 8],
        ];
        const DURATION = 5000; // 5s cycle

        function easeInOut(t) {
            return t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2;
        }

        function buildPath(coords) {
            return `M ${coords[0].toFixed(2)} ${coords[1].toFixed(2)} `
                + `C ${coords[2].toFixed(2)} ${coords[3].toFixed(2)} ${coords[4].toFixed(2)} ${coords[5].toFixed(2)} ${coords[6].toFixed(2)} ${coords[7].toFixed(2)} `
                + `C ${coords[8].toFixed(2)} ${coords[9].toFixed(2)} ${coords[10].toFixed(2)} ${coords[11].toFixed(2)} ${coords[12].toFixed(2)} ${coords[13].toFixed(2)} `
                + `C ${coords[14].toFixed(2)} ${coords[15].toFixed(2)} ${coords[16].toFixed(2)} ${coords[17].toFixed(2)} ${coords[18].toFixed(2)} ${coords[19].toFixed(2)} `
                + `C ${coords[20].toFixed(2)} ${coords[21].toFixed(2)} ${coords[22].toFixed(2)} ${coords[23].toFixed(2)} ${coords[24].toFixed(2)} ${coords[25].toFixed(2)} Z`;
        }

        function tick(now) {
            if (!animStart) animStart = now - 900; // mulai dekat fase infinity agar langsung terlihat bentuk morphing infinity
            const elapsed = (now - animStart) % DURATION;
            const progress = elapsed / DURATION; // 0..1
            const segFloat = progress * 4;
            const segIdx = Math.min(3, Math.floor(segFloat));
            const localT = easeInOut(segFloat - segIdx);

            const from = keyframes[segIdx];
            const to = keyframes[segIdx + 1];
            const interpolated = from.map((v, i) => v + (to[i] - v) * localT);

            if (morphPath) {
                morphPath.setAttribute('d', buildPath(interpolated));
            }
            rafId = requestAnimationFrame(tick);
        }

        function startAnim() {
            if (rafId) cancelAnimationFrame(rafId);
            animStart = null;
            rafId = requestAnimationFrame(tick);
        }

        function stopAnim() {
            if (rafId) {
                cancelAnimationFrame(rafId);
                rafId = null;
            }
        }

        window.PorminLoader = {
            show: function () {
                if (!loader) return;
                clearTimeout(hideTimer);
                loader.classList.add('is-visible');
                startAnim();
                hideTimer = setTimeout(() => {
                    loader.classList.remove('is-visible');
                    stopAnim();
                }, 12000);
            },
            hide: function () {
                if (!loader) return;
                clearTimeout(hideTimer);
                loader.classList.remove('is-visible');
                stopAnim();
            }
        };

        window.addEventListener('pageshow', () => window.PorminLoader.hide());

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form || form.hasAttribute('data-no-loader') || form.target === '_blank') return;
            if (!e.defaultPrevented) {
                window.PorminLoader.show();
            }
        });

        document.addEventListener('click', function (e) {
            const link = e.target.closest('a[href]');
            if (!link) return;
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            if (link.hasAttribute('download') || link.hasAttribute('data-no-loader') || link.hasAttribute('data-bs-toggle')) return;
            if (link.target === '_blank') return;

            const href = link.getAttribute('href') || '';
            if (
                href === '' ||
                href.startsWith('#') ||
                href.startsWith('javascript:') ||
                href.startsWith('mailto:') ||
                href.startsWith('tel:') ||
                href.includes('wa.me') ||
                href.includes('/pdf') ||
                href.includes('/export') ||
                href.includes('/template') ||
                href.includes('observation-letter') ||
                href.includes('observation-pdf')
            ) {
                return;
            }

            window.PorminLoader.show();
        });
    })();
</script>
@stack('scripts')
</body>
</html>