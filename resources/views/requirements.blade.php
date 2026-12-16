@extends('layouts.public')
@section('title', 'Persyaratan Pendaftaran - Al-Azhar Cairo Palembang')

@section('content')
<!-- Hero Section -->
<section class="req-hero py-4 py-md-5 text-white position-relative overflow-hidden text-center">
    <div class="container position-relative py-2" style="z-index: 2; max-width: 820px;">
        <div class="d-inline-block mb-3" style="background: rgba(167, 139, 250, 0.24); backdrop-filter: blur(8px); border: 1px solid rgba(233, 216, 253, 0.28); padding: 0.35rem 1.25rem; transform: skewX(-18deg); border-radius: 4px; font-size: 0.78rem; letter-spacing: 0.05em; font-weight: 600;">
            <span class="d-inline-flex align-items-center gap-2" style="transform: skewX(18deg);">
                <i class="bi bi-file-earmark-check-fill text-warning"></i> DOKUMEN &amp; KETENTUAN PPDB
            </span>
        </div>
        <h1 class="display-6 fw-bold mb-2" style="font-family: 'Arsenica Antiqua', Georgia, serif; letter-spacing: -0.01em;">
            Persyaratan Pendaftaran
        </h1>
        <p class="mb-0 text-white-50 small mx-auto" style="max-width: 640px; line-height: 1.6;">
            Daftar lengkap berkas administrasi dan persyaratan wajib calon murid baru Al-Azhar Cairo Palembang untuk setiap jenjang pendidikan.
        </p>
    </div>
</section>

<!-- Content Grid Section -->
<section class="py-4 py-md-5" style="background: #FDFBFE;">
    <div class="container py-2" style="max-width: 1200px;">
        <!-- Filter Jenjang Tabs (Responsif) -->
        @if(count($requirements) > 1)
            <div class="d-flex align-items-center justify-content-center flex-wrap gap-2 mb-4 pb-2" id="reqFilterTabs">
                <button type="button" class="btn btn-sm rounded-pill px-3 py-1.5 fw-semibold filter-tab-btn active" data-target="all">
                    Semua Jenjang
                </button>
                @foreach($requirements as $key => $req)
                    <button type="button" class="btn btn-sm rounded-pill px-3 py-1.5 fw-semibold filter-tab-btn" data-target="{{ $key }}">
                        {{ explode(' ', $req['title'])[0] }}
                    </button>
                @endforeach
            </div>
        @endif

        <!-- Grid Kartu Persyaratan per Jenjang -->
        @php
            $colClass = count($requirements) <= 3 ? 'col-12 col-md-4' : 'col-12 col-md-6 col-lg-3';
        @endphp
        <div class="row g-3 g-lg-4 justify-content-center" id="reqGridContainer">
            @foreach($requirements as $key => $req)
                <div class="{{ $colClass }} req-card-item" data-jenjang="{{ $key }}">
                    <div class="card h-100 border rounded-4 shadow-xs bg-white req-card overflow-hidden d-flex flex-column" style="border-color: {{ $req['border_color'] }} !important;">
                        <!-- Card Header Top Bar (Persis seperti acuan gambar) -->
                        <div class="p-3 py-3 border-bottom d-flex align-items-center justify-content-between gap-2" style="background: {{ $req['bg_light'] }}; border-color: {{ $req['border_color'] }} !important;">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; background: #FFFFFF; color: {{ $req['color'] }}; font-size: 0.95rem; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
                                    <i class="bi {{ $req['icon'] }}"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark lh-1" style="font-size: 0.88rem;">{{ $req['title'] }}</h6>
                                    <small class="text-muted" style="font-size: 0.72rem;">{{ $req['grade_label'] }}</small>
                                </div>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body p-3 p-sm-4 d-flex flex-column flex-grow-1">
                            <!-- Judul Syarat Pendaftaran -->
                            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                                <h3 class="h6 fw-bold mb-0 text-dark" style="font-family: 'Arsenica Antiqua', Georgia, serif; letter-spacing: -0.01em; font-size: 1.05rem;">
                                    Syarat Pendaftaran
                                </h3>
                                <span class="badge rounded-pill fw-semibold px-2 py-0.5" style="background: {{ $req['bg_light'] }}; color: {{ $req['color'] }}; font-size: 0.68rem; border: 1px solid {{ $req['border_color'] }};">
                                    {{ $req['badge'] }}
                                </span>
                            </div>

                            <!-- List Persyaratan -->
                            <div class="d-flex flex-column gap-2 flex-grow-1">
                                @foreach($req['items'] as $item)
                                    @php
                                        $hasStar = str_ends_with(trim($item), '*');
                                        $cleanText = rtrim(trim($item), '*');
                                    @endphp
                                    <div class="d-flex align-items-start gap-2 req-item-row" style="font-size: 0.835rem; line-height: 1.5; color: #374151;">
                                        <i class="bi bi-dot flex-shrink-0 mt-n1" style="color: {{ $req['color'] }}; font-size: 1.6rem; margin-top: -6px; margin-bottom: -6px;"></i>
                                        <div>
                                            <span>{{ ltrim($cleanText, "•- ") }}</span>
                                            @if($hasStar)
                                                <span class="text-danger fw-bold ms-0.5" title="Wajib diserahkan saat observasi">*</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Card Footer Button -->
                            <div class="mt-4 pt-2 border-top">
                                <a href="{{ route('registration.create') }}" class="btn btn-sm w-100 rounded-pill py-2 fw-semibold d-flex align-items-center justify-content-center gap-2 req-card-cta" style="background: {{ $req['bg_light'] }}; color: {{ $req['color'] }}; border: 1px solid {{ $req['border_color'] }}; font-size: 0.8rem;">
                                    <span>Daftar {{ explode(' ', $req['title'])[0] }}</span> <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Catatan & Keterangan Tambahan -->
        <div class="card border-0 rounded-4 shadow-xs mt-4 mt-lg-5 p-3 p-md-4" style="background: linear-gradient(135deg, #FAF7FD 0%, #F4EEF8 100%); border: 1.5px solid #E9D8FD !important;">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex flex-column flex-sm-row align-items-start gap-2 gap-sm-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: #F3E8FF; color: #6B2D8C; font-size: 1.15rem;">
                            <i class="bi bi-info-circle-fill"></i>
                        </div>
                        <strong class="text-dark d-sm-none" style="font-size: 0.92rem; line-height: 1.3;">Catatan Penting Calon Murid &amp; Orang Tua:</strong>
                    </div>
                    <div class="small text-secondary" style="line-height: 1.6;">
                        <strong class="text-dark d-none d-sm-block mb-1">Catatan Penting Calon Murid &amp; Orang Tua:</strong>
                        <div class="mb-1">• Berkas bertanda bintang (<span class="text-danger fw-bold">*</span>) wajib diserahkan saat pelaksanaan observasi tatap muka.</div>
                        <div class="mb-1">• Pembayaran uang pendaftaran dapat diselesaikan secara online atau melalui kasir resmi sekolah.</div>
                        <div>• Bukti Pendaftaran Resmi format PDF dapat diunduh langsung setelah mengisi formulir pendaftaran.</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 flex-shrink-0 justify-content-md-end flex-wrap req-action-buttons pt-1 pt-md-0">
                    @php
                        $phone = $settings['contact_phone'] ?? '0711-000-0000';
                        $cleanPhone = preg_replace('/[^0-9+]/', '', (string)$phone);
                        $waNumber = preg_replace('/^0/', '62', $cleanPhone);
                    @endphp
                    @if($waNumber)
                        <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Panitia%20PPDB%20Al-Azhar%20Cairo%20Palembang,%20saya%20ingin%20bertanya%20seputar%20persyaratan%20pendaftaran" target="_blank" class="btn btn-whatsapp rounded-pill fw-semibold shadow-2xs d-inline-flex align-items-center justify-content-center gap-2 text-nowrap">
                            <i class="bi bi-whatsapp wa-btn-icon"></i>
                            <span>Chat WhatsApp</span>
                        </a>
                    @endif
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
    /* Hero Style (Sama persis dengan Gradasi Beranda) */
    .req-hero {
        background: linear-gradient(135deg, #240A34 0%, var(--azhar-green-dark, #3A154F) 55%, var(--azhar-green, #6B2D8C) 100%);
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .req-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle at 15% 20%, rgba(167, 139, 250, 0.18), transparent 40%), radial-gradient(circle at 85% 80%, rgba(255, 255, 255, 0.06), transparent 40%);
        pointer-events: none;
    }

    /* Filter Tabs */
    .filter-tab-btn {
        background: #FFFFFF;
        color: #4B5563;
        border: 1px solid #E5E7EB;
        font-size: 0.8rem;
        transition: all 0.2s ease;
    }
    .filter-tab-btn:hover {
        background: #F3E8FF;
        color: #6B2D8C;
        border-color: #E9D8FD;
    }
    .filter-tab-btn.active {
        background: var(--azhar-green, #6B2D8C) !important;
        color: #FFFFFF !important;
        border-color: var(--azhar-green, #6B2D8C) !important;
        box-shadow: 0 3px 10px rgba(107, 45, 140, 0.2);
    }

    /* Req Cards */
    .req-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .req-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08) !important;
    }
    .req-card-cta {
        transition: all 0.2s ease;
    }
    .req-card:hover .req-card-cta {
        filter: brightness(0.95);
    }

    /* Action Buttons (WhatsApp & Register) */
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

    @media (max-width: 991px) {
        .req-card-item {
            margin-bottom: 0.5rem;
        }
    }

    @media (max-width: 768px) {
        .req-hero {
            padding-top: 2rem !important;
            padding-bottom: 2rem !important;
        }
        .display-6 {
            font-size: 1.6rem;
        }
        .filter-tab-btn {
            font-size: 0.75rem;
            padding: 0.35rem 0.75rem;
        }
        .req-card .card-body {
            padding: 1.15rem !important;
        }
        .req-action-buttons {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem !important;
        }
        .req-action-buttons .btn-whatsapp,
        .req-action-buttons .shiny-cta {
            flex: 1 1 calc(50% - 0.25rem);
            display: inline-flex !important;
            justify-content: center;
            text-align: center;
            font-size: 0.8rem !important;
            padding: 0.5rem 0.75rem !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterTabs = document.querySelectorAll('#reqFilterTabs .filter-tab-btn');
    const cards = document.querySelectorAll('.req-card-item');
    const defaultColClass = '{{ $colClass }}';
    const singleColClass = 'col-12 col-md-8 col-lg-5 col-xl-4';

    filterTabs.forEach(tab => {
        tab.addEventListener('click', function () {
            filterTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            const target = this.getAttribute('data-target');

            cards.forEach(card => {
                const jenjang = card.getAttribute('data-jenjang');
                if (target === 'all' || target === jenjang) {
                    card.classList.remove('d-none');
                    // Saat memilih satu jenjang, atur lebar kartu agar proporsional di tengah
                    if (target === 'all') {
                        card.className = defaultColClass + ' req-card-item';
                    } else {
                        card.className = singleColClass + ' req-card-item';
                    }
                } else {
                    card.classList.add('d-none');
                }
            });
        });
    });
});
</script>
@endpush
@endsection

