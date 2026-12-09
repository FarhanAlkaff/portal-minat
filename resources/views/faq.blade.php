@extends('layouts.public')
@section('title', 'Pertanyaan Umum (FAQ) - Al-Azhar Cairo Palembang')

@section('content')
<!-- Hero FAQ Section -->
<section class="faq-hero py-5 text-white position-relative overflow-hidden">
    <div class="container position-relative py-3 py-lg-4 text-center" style="z-index: 2; max-width: 820px;">
        <div class="d-inline-block mb-3" style="background: rgba(167, 139, 250, 0.24); backdrop-filter: blur(8px); border: 1px solid rgba(233, 216, 253, 0.28); padding: 0.35rem 1.25rem; transform: skewX(-18deg); border-radius: 4px; font-size: 0.82rem; letter-spacing: 0.05em; font-weight: 600;">
            <span class="d-inline-flex align-items-center gap-2" style="transform: skewX(18deg);">
                <i class="bi bi-question-circle-fill" style="color: #F3E8FF;"></i> PUSAT BANTUAN &amp; INFORMASI
            </span>
        </div>
        <h1 class="display-5 fw-bold mb-3" style="font-family: 'Arsenica Antiqua', Georgia, serif; letter-spacing: -0.02em;">
            Pertanyaan yang Sering Ditanyakan (FAQ)
        </h1>
        <p class="lead mb-4 text-white-50" style="font-size: 1.05rem; line-height: 1.6;">
            Temukan jawaban lengkap seputar alur pendaftaran, persyaratan berkas, observasi calon murid, dan aturan usia di Al-Azhar Cairo Palembang.
        </p>

        <!-- Search Box -->
        <div class="faq-search-wrapper mx-auto shadow-lg rounded-pill p-1.5 bg-white d-flex align-items-center">
            <span class="ps-3 text-muted">
                <i class="bi bi-search fs-5 text-purple"></i>
            </span>
            <input type="text" id="faqSearchInput" class="form-control border-0 shadow-none px-3 py-2.5 bg-transparent" placeholder="Ketik kata kunci (misal: usia, berkas, nomor pendaftaran...)" aria-label="Cari pertanyaan...">
            <button type="button" id="faqSearchClear" class="btn btn-sm btn-link text-muted me-2 d-none" title="Bersihkan pencarian">
                <i class="bi bi-x-circle-fill fs-5"></i>
            </button>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-5" style="background: var(--azhar-cream);">
    <div class="container py-2" style="max-width: 920px;">
        <!-- Kategori Filter Pills -->
        @php
            $categories = $faqs->pluck('category')->unique()->filter()->values();
        @endphp
        @if($categories->count() > 1)
            <div class="d-flex align-items-center justify-content-center flex-wrap gap-2 mb-4 pb-2" id="faqCategoryFilter">
                <button type="button" class="btn btn-sm rounded-pill px-3 py-2 fw-semibold filter-btn active" data-filter="all">
                    Semua Kategori <span class="badge rounded-pill bg-white text-dark ms-1">{{ $faqs->count() }}</span>
                </button>
                @foreach($categories as $cat)
                    @php $catCount = $faqs->where('category', $cat)->count(); @endphp
                    <button type="button" class="btn btn-sm rounded-pill px-3 py-2 fw-semibold filter-btn" data-filter="{{ Str::slug($cat) }}">
                        {{ $cat }} <span class="badge rounded-pill bg-white text-dark ms-1">{{ $catCount }}</span>
                    </button>
                @endforeach
            </div>
        @endif

        <!-- Empty Search Notice -->
        <div id="faqNoResults" class="text-center py-5 d-none">
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; background: #F3E8FF; color: var(--azhar-green);">
                <i class="bi bi-search display-6"></i>
            </div>
            <h5 class="fw-bold text-dark mb-1">Pertanyaan Tidak Ditemukan</h5>
            <p class="text-muted small mb-3">Tidak ada pertanyaan yang cocok dengan kata kunci pencarian Anda.</p>
            <button type="button" class="btn btn-sm btn-outline-azhar rounded-pill px-3 py-1.5" onclick="resetFaqSearch()">
                Tampilkan Semua FAQ
            </button>
        </div>

        <!-- Accordion FAQ -->
        <div class="accordion faq-accordion d-flex flex-column gap-3" id="faqAccordion">
            @forelse($faqs as $index => $faq)
                <div class="accordion-item faq-item border-0 rounded-4 shadow-xs overflow-hidden bg-white" data-category="{{ Str::slug($faq->category) }}" data-keywords="{{ strtolower($faq->question . ' ' . $faq->answer . ' ' . $faq->category) }}">
                    <h2 class="accordion-header" id="heading-{{ $faq->id }}">
                        <button class="accordion-button collapsed py-3 px-3 px-sm-4 fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $faq->id }}" aria-expanded="false" aria-controls="collapse-{{ $faq->id }}">
                            <div class="d-flex align-items-start gap-3 w-100 pe-2">
                                <span class="faq-icon-q rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                                    Q
                                </span>
                                <div class="flex-grow-1">
                                    <div class="faq-question-text mb-1">{{ $faq->question }}</div>
                                    <span class="badge rounded-pill faq-cat-badge">{{ $faq->category }}</span>
                                </div>
                            </div>
                        </button>
                    </h2>
                    <div id="collapse-{{ $faq->id }}" class="accordion-collapse collapse" aria-labelledby="heading-{{ $faq->id }}" data-bs-parent="#faqAccordion">
                        <div class="accordion-body pt-1 pb-4 px-3 px-sm-4">
                            <div class="d-flex align-items-start gap-3">
                                <span class="faq-icon-a rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                                    A
                                </span>
                                <div class="faq-answer-text flex-grow-1 text-secondary" style="line-height: 1.7; font-size: 0.95rem; white-space: pre-line;">{{ $faq->answer }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5 bg-white rounded-4 shadow-sm p-4">
                    <i class="bi bi-info-circle display-5 text-muted mb-3 d-block"></i>
                    <h5 class="fw-bold text-dark">Belum Ada Daftar Pertanyaan</h5>
                    <p class="text-muted small mb-0">Pertanyaan umum (FAQ) sedang diperbarui oleh panitia.</p>
                </div>
            @endforelse
        </div>

        <!-- Kontak Call to Action (Jika belum puas / ada pertanyaan lain) -->
        <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 mt-5 text-center text-md-start" style="background: linear-gradient(135deg, #FAF7FD 0%, #F5EEFA 100%); border: 1.5px solid #E9D8FD !important;">
            <div class="row align-items-center g-3">
                <div class="col-md-8">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill small fw-semibold mb-2" style="background: #F3E8FF; color: var(--azhar-green); font-size: 0.75rem;">
                        <i class="bi bi-chat-heart-fill"></i> MASIH ADA PERTANYAAN LAIN?
                    </div>
                    <h4 class="fw-bold text-dark mb-1" style="font-family: 'Arsenica Antiqua', Georgia, serif;">Belum Menemukan Jawaban Anda?</h4>
                    <p class="text-secondary small mb-0">Tim Panitia PMB Al-Azhar Cairo Palembang siap membantu Anda melalui layanan WhatsApp atau kunjungan langsung ke kampus.</p>
                </div>
                <div class="col-md-4 text-md-end">
                    @php
                        $phone = $settings['contact_phone'] ?? null;
                        $cleanPhone = preg_replace('/[^0-9+]/', '', (string)$phone);
                    @endphp
                    @if($phone)
                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', $cleanPhone) }}?text=Halo%20Panitia%20PMB%20Al-Azhar%20Cairo%20Palembang,%20saya%20ingin%20bertanya%20mengenai%20pendaftaran" target="_blank" class="btn btn-azhar rounded-pill px-4 py-2.5 shadow-sm d-inline-flex align-items-center gap-2">
                            <i class="bi bi-whatsapp fs-5 text-success"></i>
                            <span>Hubungi Kami via WA</span>
                        </a>
                    @else
                        <a href="{{ route('landing') }}" class="btn btn-outline-azhar rounded-pill px-4 py-2.5">
                            Kembali ke Beranda
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Back to Home Button -->
        <div class="text-center mt-4">
            <a href="{{ route('landing') }}" class="btn btn-link text-decoration-none text-muted fw-semibold d-inline-flex align-items-center gap-1">
                <i class="bi bi-arrow-left"></i> Kembali ke Halaman Utama
            </a>
        </div>
    </div>
</section>

@push('head')
<style>
    /* Hero section */
    .faq-hero {
        background: linear-gradient(135deg, #240A34 0%, var(--azhar-green-dark) 55%, var(--azhar-green) 100%);
    }
    .faq-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle at 15% 20%, rgba(167, 139, 250, 0.22), transparent 45%),
                          radial-gradient(circle at 85% 80%, rgba(255, 255, 255, 0.08), transparent 45%);
    }

    .faq-search-wrapper {
        max-width: 620px;
        border: 2px solid rgba(233, 216, 253, 0.4);
        transition: all 0.25s ease;
    }
    .faq-search-wrapper:focus-within {
        border-color: #A78BFA;
        box-shadow: 0 8px 25px rgba(107, 45, 140, 0.25) !important;
    }

    /* Filter Pills */
    .filter-btn {
        background: #FFFFFF;
        color: #4A5568;
        border: 1px solid #E2E8F0;
        transition: all 0.2s ease;
    }
    .filter-btn:hover {
        background: #F3E8FF;
        color: var(--azhar-green);
        border-color: #D8B4FE;
    }
    .filter-btn.active {
        background: var(--azhar-green) !important;
        color: #FFFFFF !important;
        border-color: var(--azhar-green) !important;
        box-shadow: 0 4px 12px rgba(107, 45, 140, 0.2);
    }
    .filter-btn.active .badge {
        background: rgba(255, 255, 255, 0.25) !important;
        color: #FFFFFF !important;
    }

    /* Accordion Custom Styling */
    .faq-accordion .accordion-item {
        border: 1.5px solid #F1EDF7 !important;
        transition: all 0.2s ease;
    }
    .faq-accordion .accordion-item:hover {
        border-color: #D8B4FE !important;
        box-shadow: 0 8px 22px rgba(107, 45, 140, 0.06);
    }
    .faq-accordion .accordion-button {
        background: #FFFFFF;
        box-shadow: none !important;
        border-radius: 16px !important;
    }
    .faq-accordion .accordion-button:not(.collapsed) {
        background: #FAF8FD;
        color: var(--azhar-green-dark) !important;
        border-bottom-left-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }
    .faq-accordion .accordion-button::after {
        background-size: 1.1rem;
        filter: grayscale(1);
        transition: transform 0.2s ease, filter 0.2s ease;
    }
    .faq-accordion .accordion-button:not(.collapsed)::after {
        filter: none;
    }

    .faq-icon-q {
        width: 32px;
        height: 32px;
        background: #F3E8FF;
        color: var(--azhar-green);
        font-weight: 800;
        font-size: 0.9rem;
        border: 1px solid #E9D8FD;
    }
    .faq-icon-a {
        width: 32px;
        height: 32px;
        background: #ECFDF5;
        color: #059669;
        font-weight: 800;
        font-size: 0.9rem;
        border: 1px solid #A7F3D0;
    }
    .faq-cat-badge {
        background: #F8FAFC;
        color: #64748B;
        border: 1px solid #E2E8F0;
        font-size: 0.72rem;
        font-weight: 600;
    }
    .text-purple {
        color: var(--azhar-green);
    }
    .shadow-xs {
        box-shadow: 0 2px 10px rgba(107, 45, 140, 0.04);
    }

    /* Responsiveness */
    @media (max-width: 575.98px) {
        .faq-question-text {
            font-size: 0.95rem;
        }
        .faq-icon-q, .faq-icon-a {
            width: 28px;
            height: 28px;
            font-size: 0.8rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('faqSearchInput');
        const clearBtn = document.getElementById('faqSearchClear');
        const items = document.querySelectorAll('.faq-item');
        const filterBtns = document.querySelectorAll('#faqCategoryFilter .filter-btn');
        const noResults = document.getElementById('faqNoResults');

        let activeCategory = 'all';

        function filterFaq() {
            const query = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;

            if (query.length > 0) {
                clearBtn.classList.remove('d-none');
            } else {
                clearBtn.classList.add('d-none');
            }

            items.forEach(item => {
                const itemCategory = item.getAttribute('data-category');
                const keywords = item.getAttribute('data-keywords') || '';

                const matchesCategory = (activeCategory === 'all' || itemCategory === activeCategory);
                const matchesSearch = (query === '' || keywords.includes(query));

                if (matchesCategory && matchesSearch) {
                    item.classList.remove('d-none');
                    visibleCount++;
                } else {
                    item.classList.add('d-none');
                }
            });

            if (visibleCount === 0) {
                noResults.classList.remove('d-none');
            } else {
                noResults.classList.add('d-none');
            }
        }

        searchInput.addEventListener('input', filterFaq);

        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            filterFaq();
            searchInput.focus();
        });

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                activeCategory = this.getAttribute('data-filter');
                filterFaq();
            });
        });

        window.resetFaqSearch = function () {
            searchInput.value = '';
            activeCategory = 'all';
            filterBtns.forEach(b => b.classList.remove('active'));
            const allBtn = document.querySelector('[data-filter="all"]');
            if (allBtn) allBtn.classList.add('active');
            filterFaq();
        };
    });
</script>
@endpush
@endsection

