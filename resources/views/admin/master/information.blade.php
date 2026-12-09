@extends('layouts.admin')
@section('title', 'Pengaturan Website')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="section-title mb-0">Pengaturan Website & PPDB</h1>
        <small class="text-muted">Kelola konten landing page, teks informasi, pengumuman berjalan, dan integrasi WhatsApp</small>
    </div>
    <div>
        <a href="{{ route('landing') }}" target="_blank" class="btn btn-outline-secondary rounded-3 px-3 shadow-xs">
            <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Landing Page
        </a>
    </div>
</div>

<form method="POST" action="{{ route('admin.information.save') }}" enctype="multipart/form-data" id="settingsForm">
    @csrf

    <!-- Static Top Navigation & Save Bar -->
    <div class="card border-0 rounded-4 shadow-sm p-3 mb-4 bg-white">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <ul class="nav nav-pills gap-1" id="settingsTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill px-3 py-2 fw-semibold" id="branding-tab" data-bs-toggle="pill" data-bs-target="#branding" type="button" role="tab">
                        <i class="bi bi-palette me-1"></i> Branding & Hero
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="content-tab" data-bs-toggle="pill" data-bs-target="#content-info" type="button" role="tab">
                        <i class="bi bi-file-text me-1"></i> Konten PPDB
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="announcement-tab" data-bs-toggle="pill" data-bs-target="#announcement" type="button" role="tab">
                        <i class="bi bi-megaphone me-1"></i> Pengumuman
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="whatsapp-tab" data-bs-toggle="pill" data-bs-target="#whatsapp" type="button" role="tab">
                        <i class="bi bi-whatsapp me-1 text-success"></i> WhatsApp
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="contact-tab" data-bs-toggle="pill" data-bs-target="#contact" type="button" role="tab">
                        <i class="bi bi-telephone me-1"></i> Kontak
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="slider-tab" data-bs-toggle="pill" data-bs-target="#slider-content" type="button" role="tab">
                        <i class="bi bi-images me-1 text-azhar"></i> Slider Foto <span class="badge bg-secondary rounded-pill ms-1" style="font-size:0.7rem;">{{ $sliders->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="faq-tab" data-bs-toggle="pill" data-bs-target="#faq-content" type="button" role="tab">
                        <i class="bi bi-patch-question-fill me-1 text-azhar"></i> Kelola FAQ <span class="badge bg-purple rounded-pill ms-1" style="font-size:0.7rem; background: var(--azhar-green); color: #fff;">{{ $faqs->count() }}</span>
                    </button>
                </li>
            </ul>

            <button type="submit" class="btn btn-azhar px-4 py-2 rounded-3 shadow-xs" data-testid="btn-save-info">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>
        </div>
    </div>

    <!-- Tab Contents -->
    <div class="tab-content" id="settingsTabContent">
        <!-- TAB 1: BRANDING & HERO -->
        <div class="tab-pane fade show active" id="branding" role="tabpanel">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                        <h5 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-stars text-warning"></i> Bagian Hero Landing Page
                        </h5>
                        <p class="text-muted small">Teks utama yang pertama kali dilihat pengunjung saat membuka halaman depan.</p>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul Hero (Headline) <span class="text-danger">*</span></label>
                            <input class="form-control" name="landing_hero_title" value="{{ $settings['landing_hero_title'] ?? '' }}" placeholder="Penerimaan Peserta Didik Baru">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Subjudul Hero</label>
                            <input class="form-control" name="landing_hero_subtitle" value="{{ $settings['landing_hero_subtitle'] ?? '' }}" placeholder="Tahun Ajaran 2026/2027">
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Deskripsi Singkat Hero</label>
                            <textarea class="form-control" rows="3" name="landing_hero_description" placeholder="Selamat datang di portal resmi pendaftaran Al-Azhar Cairo Palembang...">{{ $settings['landing_hero_description'] ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                        <h5 class="fw-bold mb-1 text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-pen-fill text-success"></i> Kepala Sekolah &amp; TTD Digital (SK Hasil Observasi)
                        </h5>
                        <p class="text-muted small mb-3">Ditampilkan otomatis pada dokumen PDF <strong>SK Hasil Observasi</strong> yang dapat diunduh oleh orang tua murid.</p>
                        @php
                            $sigPath = $settings['principal_signature_path'] ?? null;
                            $stampPath = $settings['principal_stamp_path'] ?? null;
                        @endphp
                        <div class="row g-3">
                            <div class="col-md-7">
                                <label class="form-label fw-semibold">Nama Kepala Sekolah</label>
                                <input class="form-control" name="principal_name" value="{{ $settings['principal_name'] ?? '' }}" placeholder="Contoh: Pretti Maha Sari, S.Pd., Gr., M.Pd" data-testid="input-principal-name">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-semibold">NIY / NIP (Opsional)</label>
                                <input class="form-control" name="principal_nip" value="{{ $settings['principal_nip'] ?? '' }}" placeholder="Contoh: 199110201401170032">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label fw-semibold">Unggah Scan Tanda Tangan (PNG Transparan disarankan)</label>
                                <input type="file" name="principal_signature" accept="image/*" class="form-control" data-testid="input-principal-signature">
                                <small class="text-muted">Format: PNG, JPG, WebP, SVG (Maks. 2MB)</small>
                            </div>
                            <div class="col-md-5">
                                <div class="p-2 rounded-3 text-center h-100 d-flex flex-column justify-content-center" style="background:#FAF7FC;border:1px dashed #D8B4FE;">
                                    @if($sigPath && file_exists(public_path($sigPath)))
                                        <img src="{{ asset($sigPath) }}?v={{ time() }}" style="max-height:60px;object-fit:contain;" class="mx-auto mb-1">
                                        <div class="form-check form-switch d-inline-flex justify-content-center gap-2 small">
                                            <input class="form-check-input" type="checkbox" name="principal_signature_remove" value="1" id="sigRemove">
                                            <label class="form-check-label text-danger" for="sigRemove">Hapus TTD</label>
                                        </div>
                                    @else
                                        <span class="small text-muted">Belum ada TTD terunggah</span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-7">
                                <label class="form-label fw-semibold">Unggah Stempel Sekolah (Opsional, PNG Transparan)</label>
                                <input type="file" name="principal_stamp" accept="image/*" class="form-control" data-testid="input-principal-stamp">
                            </div>
                            <div class="col-md-5">
                                <div class="p-2 rounded-3 text-center h-100 d-flex flex-column justify-content-center" style="background:#FAF7FC;border:1px dashed #D8B4FE;">
                                    @if($stampPath && file_exists(public_path($stampPath)))
                                        <img src="{{ asset($stampPath) }}?v={{ time() }}" style="max-height:60px;object-fit:contain;" class="mx-auto mb-1">
                                        <div class="form-check form-switch d-inline-flex justify-content-center gap-2 small">
                                            <input class="form-check-input" type="checkbox" name="principal_stamp_remove" value="1" id="stampRemove">
                                            <label class="form-check-label text-danger" for="stampRemove">Hapus Stempel</label>
                                        </div>
                                    @else
                                        <span class="small text-muted">Belum ada stempel</span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tanggal Mulai Daftar Ulang (SK)</label>
                                <input class="form-control" name="sk_rereg_start_date" value="{{ $settings['sk_rereg_start_date'] ?? '20 Juli 2026' }}" placeholder="20 Juli 2026">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Batas Akhir Daftar Ulang (SK)</label>
                                <input class="form-control" name="sk_rereg_end_date" value="{{ $settings['sk_rereg_end_date'] ?? '29 Juli 2026' }}" placeholder="29 Juli 2026">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Rincian Biaya Daftar Ulang di SK (1 item per baris: <code>Nama Item|Nominal</code>)</label>
                                <textarea class="form-control font-monospace small" rows="5" name="sk_fee_items" placeholder="Wakaf Pembangunan|7500000&#10;Infaq Pendidikan|4500000&#10;Seragam|1300000&#10;Buku Setahun + LK Setahun|1000000&#10;SPP Juli 2026|900000">{{ $settings['sk_fee_items'] ?? "Wakaf Pembangunan|7500000\nInfaq Pendidikan|4500000\nSeragam|1300000\nBuku Setahun + LK Setahun|1000000\nSPP Juli 2026|900000" }}</textarea>
                            </div>
                            <div class="col-md-7">
                                <label class="form-label fw-semibold">Keterangan Diskon (Opsional)</label>
                                <input class="form-control" name="sk_discount_label" value="{{ $settings['sk_discount_label'] ?? 'Discount (25% dari Wakaf Pembangunan)' }}" placeholder="Discount (25% dari Wakaf Pembangunan)">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-semibold">Nominal Diskon (Rp)</label>
                                <input type="number" class="form-control" name="sk_discount_amount" value="{{ $settings['sk_discount_amount'] ?? '1875000' }}" min="0">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 rounded-4 shadow-sm p-4">
                        <h5 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-image text-primary"></i> Logo Sekolah
                        </h5>
                        @php $logo = $settings['logo_path'] ?? null; @endphp
                        <div class="text-center p-3 mb-3 rounded-4" style="background:#FAF7FC;border:1px dashed #D8B4FE;">
                            @if($logo && file_exists(public_path($logo)))
                                <img src="{{ asset($logo) }}?v={{ time() }}" style="max-width:140px;max-height:140px;object-fit:contain;" data-testid="current-logo" class="img-fluid rounded-2">
                                <div class="mt-2 small text-muted">Logo saat ini aktif</div>
                            @else
                                <div class="text-muted py-4">
                                    <i class="bi bi-image display-5 d-block text-muted opacity-50 mb-2"></i>
                                    <span>Belum ada logo terunggah</span>
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Unggah File Logo Baru</label>
                            <input type="file" name="logo" accept="image/*" class="form-control" data-testid="input-logo">
                            <small class="text-muted">Format: PNG, SVG, JPG, WebP (Maks. 2MB)</small>
                        </div>

                        @if($logo)
                        <div class="form-check form-switch p-2 rounded-3" style="background:#FFF1F2;border:1px solid #FECDD3;">
                            <input type="checkbox" class="form-check-input ms-0 me-2" name="logo_remove" value="1" id="rm" role="switch">
                            <label for="rm" class="form-check-label text-danger fw-semibold" style="cursor:pointer;font-size:0.85rem;">
                                Hapus logo saat ini
                            </label>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: KONTEN PPDB -->
        <div class="tab-pane fade" id="content-info" role="tabpanel">
            <div class="card border-0 rounded-4 shadow-sm p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-journal-text text-primary"></i> Konten Halaman Informasi PPDB
                        </h5>
                        <small class="text-muted">Teks panduan dan rincian yang ditampilkan pada menu informasi pendaftaran calon siswa</small>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 h-100" style="background:#FAF7FC;border:1px solid #ECE3F5;">
                            <label class="form-label fw-bold text-dark d-flex align-items-center gap-2">
                                <i class="bi bi-info-circle text-primary"></i> Informasi Umum Pendaftaran
                            </label>
                            <textarea class="form-control" rows="5" name="info_pendaftaran" placeholder="Rangkuman umum mekanisme pendaftaran...">{{ $settings['info_pendaftaran'] ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="p-3.5 p-md-4 rounded-4" style="background:#FAF7FC;border:1.5px solid #E9D8FD;">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-2 border-bottom">
                                <div>
                                    <label class="form-label fw-bold text-dark mb-0 d-flex align-items-center gap-2 fs-6">
                                        <i class="bi bi-card-checklist text-azhar"></i> Rincian Persyaratan Pendaftaran per Jenjang
                                    </label>
                                    <small class="text-muted">Setiap baris teks akan otomatis menjadi poin daftar persyaratan pada halaman <code>/persyaratan</code>. Tanda bintang (*) menandakan berkas wajib.</small>
                                </div>
                                <a href="{{ route('info.persyaratan') }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3 shadow-2xs">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Halaman Persyaratan
                                </a>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="bg-white p-3 rounded-3 border h-100 shadow-2xs">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <label class="form-label fw-bold text-dark d-flex align-items-center gap-1.5 small mb-0">
                                                <span class="badge rounded-circle p-1" style="background:#F3E8FF;color:#6B2D8C;"><i class="bi bi-stars"></i></span>
                                                PG - TK Islam Al-Azhar Cairo
                                            </label>
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input" type="checkbox" name="req_pgtk_active" id="req_pgtk_active" value="1" {{ ($settings['req_pgtk_active'] ?? '1') == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label small fw-semibold" for="req_pgtk_active" style="font-size:0.75rem;">Aktif di Web</label>
                                            </div>
                                        </div>
                                        <textarea class="form-control font-monospace small" rows="6" name="req_pgtk" placeholder="Membayar Uang Pendaftaran Sebesar Rp.300.000,-*&#10;Mengisi Formulir Pendaftaran*&#10;Menyerahkan Fotocopy Akta Kelahiran Sebanyak 2(Dua) lembar, dan Memperlihatkan Akta Kelahiran yang Asli*&#10;Menyerahkan Pas Foto Berwarna Ukuran 3 X 4 Sebanyak 5 Lembar*&#10;Menyerahkan Fotocopy KTP Ayah & Ibu Sebanyak 2(Dua) Lembar*&#10;Menyerahkan Fotocopy KK Sebanyak 2(dua) Lembar*">{{ $settings['req_pgtk'] ?? "Membayar Uang Pendaftaran Sebesar Rp.300.000,-*\nMengisi Formulir Pendaftaran*\nMenyerahkan Fotocopy Akta Kelahiran Sebanyak 2(Dua) lembar, dan Memperlihatkan Akta Kelahiran yang Asli*\nMenyerahkan Pas Foto Berwarna Ukuran 3 X 4 Sebanyak 5 Lembar*\nMenyerahkan Fotocopy KTP Ayah & Ibu Sebanyak 2(Dua) Lembar*\nMenyerahkan Fotocopy KK Sebanyak 2(dua) Lembar*" }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="bg-white p-3 rounded-3 border h-100 shadow-2xs">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <label class="form-label fw-bold text-dark d-flex align-items-center gap-1.5 small mb-0">
                                                <span class="badge rounded-circle p-1" style="background:#F0FDFA;color:#0F766E;"><i class="bi bi-book-half"></i></span>
                                                SD Islam Al-Azhar Cairo
                                            </label>
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input" type="checkbox" name="req_sd_active" id="req_sd_active" value="1" {{ ($settings['req_sd_active'] ?? '1') == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label small fw-semibold" for="req_sd_active" style="font-size:0.75rem;">Aktif di Web</label>
                                            </div>
                                        </div>
                                        <textarea class="form-control font-monospace small" rows="6" name="req_sd" placeholder="Membayar Uang Pendaftaran Sebesar Rp.300.000,-*&#10;Mengisi Formulir Pendaftaran*&#10;Menyerahkan Fotocopy Akta Kelahiran Sebanyak 2(Dua) lembar, dan Memperlihatkan Akta Kelahiran yang Asli*&#10;Fotocopy Raport TK B Bagi Murid TK yang Telah di Legalisir&#10;Menyerahkan Pas Foto Berwarna Ukuran 3 X 4 Sebanyak 5 Lembar*&#10;Menyerahkan Fotocopy KTP Ayah & Ibu Sebanyak 2(Dua) Lembar*&#10;Menyerahkan Fotocopy KK Sebanyak 2(dua) Lembar*">{{ $settings['req_sd'] ?? "Membayar Uang Pendaftaran Sebesar Rp.300.000,-*\nMengisi Formulir Pendaftaran*\nMenyerahkan Fotocopy Akta Kelahiran Sebanyak 2(Dua) lembar, dan Memperlihatkan Akta Kelahiran yang Asli*\nFotocopy Raport TK B Bagi Murid TK yang Telah di Legalisir\nMenyerahkan Pas Foto Berwarna Ukuran 3 X 4 Sebanyak 5 Lembar*\nMenyerahkan Fotocopy KTP Ayah & Ibu Sebanyak 2(Dua) Lembar*\nMenyerahkan Fotocopy KK Sebanyak 2(dua) Lembar*" }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="bg-white p-3 rounded-3 border h-100 shadow-2xs">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <label class="form-label fw-bold text-dark d-flex align-items-center gap-1.5 small mb-0">
                                                <span class="badge rounded-circle p-1" style="background:#EFF6FF;color:#1D4ED8;"><i class="bi bi-mortarboard-fill"></i></span>
                                                SMP Islam Al-Azhar Cairo
                                            </label>
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input" type="checkbox" name="req_smp_active" id="req_smp_active" value="1" {{ ($settings['req_smp_active'] ?? '1') == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label small fw-semibold" for="req_smp_active" style="font-size:0.75rem;">Aktif di Web</label>
                                            </div>
                                        </div>
                                        <textarea class="form-control font-monospace small" rows="6" name="req_smp" placeholder="Membayar Uang Pendaftaran Sebesar Rp.300.000,-*&#10;Mengisi Formulir Pendaftaran*&#10;Menyerahkan Fotocopy Akta Kelahiran Sebanyak 2(Dua) lembar, dan Memperlihatkan Akta Kelahiran yang Asli*&#10;Fotocopy SKHUN (Syarat Keterangan Hasil Ujian Nasional) 2(Dua) Lembar&#10;Fotocopy Ijazah SD/MI, 2(Dua) Lembar yang Telah di Legalisir&#10;Fotocopy Nilai Rapor Kelas IV, V, dan VI SD/MI (Semester 1 dan 2), 1 (Satu) Rangkap yang Telah di Legalisir&#10;Menyerahkan Pas Foto (Berwarna Terbaru) Ukuran 3 X 4 Sebanyak 5 Lembar*&#10;Menyerahkan Fotocopy KTP Ayah & Ibu Sebanyak 2(Dua) Lembar*&#10;Menyerahkan Fotocopy Kartu Keluarga (KK) Sebanyak 2(dua) Lembar*&#10;NISN, Wajib diisi*">{{ $settings['req_smp'] ?? "Membayar Uang Pendaftaran Sebesar Rp.300.000,-*\nMengisi Formulir Pendaftaran*\nMenyerahkan Fotocopy Akta Kelahiran Sebanyak 2(Dua) lembar, dan Memperlihatkan Akta Kelahiran yang Asli*\nFotocopy SKHUN (Syarat Keterangan Hasil Ujian Nasional) 2(Dua) Lembar\nFotocopy Ijazah SD/MI, 2(Dua) Lembar yang Telah di Legalisir\nFotocopy Nilai Rapor Kelas IV, V, dan VI SD/MI (Semester 1 dan 2), 1 (Satu) Rangkap yang Telah di Legalisir\nMenyerahkan Pas Foto (Berwarna Terbaru) Ukuran 3 X 4 Sebanyak 5 Lembar*\nMenyerahkan Fotocopy KTP Ayah & Ibu Sebanyak 2(Dua) Lembar*\nMenyerahkan Fotocopy Kartu Keluarga (KK) Sebanyak 2(dua) Lembar*\nNISN, Wajib diisi*" }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="bg-white p-3 rounded-3 border h-100 shadow-2xs">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <label class="form-label fw-bold text-dark d-flex align-items-center gap-1.5 small mb-0">
                                                <span class="badge rounded-circle p-1" style="background:#FFFBEB;color:#B45309;"><i class="bi bi-award-fill"></i></span>
                                                SMA Islam Al-Azhar Cairo <span class="badge bg-secondary-subtle text-secondary ms-1" style="font-size:0.65rem;">Persiapan</span>
                                            </label>
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input" type="checkbox" name="req_sma_active" id="req_sma_active" value="1" {{ ($settings['req_sma_active'] ?? '0') == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label small fw-semibold text-muted" for="req_sma_active" style="font-size:0.75rem;">Aktif di Web</label>
                                            </div>
                                        </div>
                                        <textarea class="form-control font-monospace small" rows="6" name="req_sma" placeholder="Membayar Uang Pendaftaran Sebesar Rp.300.000,-*&#10;Mengisi Formulir Pendaftaran*&#10;Menyerahkan Fotocopy Akta Kelahiran Sebanyak 2(Dua) lembar, dan Memperlihatkan Akta Kelahiran yang Asli*&#10;Fotocopy SKL / Ijazah SMP/MTs yang Telah di Legalisir 2(Dua) Lembar&#10;Fotocopy Nilai Rapor SMP/MTs Lengkap yang Telah di Legalisir 2(Dua) Lembar&#10;Menyerahkan Pas Foto (Berwarna Terbaru) Ukuran 3 X 4 Sebanyak 5 Lembar*&#10;Menyerahkan Fotocopy KTP Ayah & Ibu Sebanyak 2(Dua) Lembar*&#10;Menyerahkan Fotocopy Kartu Keluarga (KK) Sebanyak 2(dua) Lembar*&#10;NISN, Wajib diisi*">{{ $settings['req_sma'] ?? "Membayar Uang Pendaftaran Sebesar Rp.300.000,-*\nMengisi Formulir Pendaftaran*\nMenyerahkan Fotocopy Akta Kelahiran Sebanyak 2(Dua) lembar, dan Memperlihatkan Akta Kelahiran yang Asli*\nFotocopy SKL / Ijazah SMP/MTs yang Telah di Legalisir 2(Dua) Lembar\nFotocopy Nilai Rapor SMP/MTs Lengkap yang Telah di Legalisir 2(Dua) Lembar\nMenyerahkan Pas Foto (Berwarna Terbaru) Ukuran 3 X 4 Sebanyak 5 Lembar*\nMenyerahkan Fotocopy KTP Ayah & Ibu Sebanyak 2(Dua) Lembar*\nMenyerahkan Fotocopy Kartu Keluarga (KK) Sebanyak 2(dua) Lembar*\nNISN, Wajib diisi*" }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-3 h-100" style="background:#FAF7FC;border:1px solid #ECE3F5;">
                            <label class="form-label fw-bold text-dark d-flex align-items-center gap-2">
                                <i class="bi bi-diagram-3 text-info"></i> Alur Pendaftaran
                            </label>
                            <textarea class="form-control" rows="5" name="info_alur" placeholder="Langkah 1: Mengisi formulir online, Langkah 2: Verifikasi...">{{ $settings['info_alur'] ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-3 h-100" style="background:#FAF7FC;border:1px solid #ECE3F5;">
                            <label class="form-label fw-bold text-dark d-flex align-items-center gap-2">
                                <i class="bi bi-calendar-check text-warning"></i> Jadwal & Gelombang
                            </label>
                            <textarea class="form-control" rows="5" name="info_jadwal" placeholder="Gelombang 1: Oktober - Desember, Tes Observasi: Setiap Sabtu...">{{ $settings['info_jadwal'] ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="p-3 rounded-3" style="background:#FAF7FC;border:1px solid #ECE3F5;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <label class="form-label fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                                    <i class="bi bi-question-circle text-secondary"></i> Tanya Jawab (FAQ) - Catatan Singkat
                                </label>
                                <a href="javascript:void(0)" onclick="bootstrap.Tab.getOrCreateInstance(document.getElementById('faq-tab')).show()" class="btn btn-sm btn-outline-azhar rounded-pill px-3 py-1">
                                    <i class="bi bi-gear-fill me-1"></i> Buka Manajemen Interaktif FAQ
                                </a>
                            </div>
                            <textarea class="form-control" rows="3" name="info_faq" placeholder="Catatan opsional FAQ...">{{ $settings['info_faq'] ?? '' }}</textarea>
                            <small class="text-muted mt-1 d-block"><i class="bi bi-info-circle me-1"></i>Daftar pertanyaan & jawaban FAQ kini dikelola secara interaktif (Tambah/Edit/Hapus) melalui tab <strong>Kelola FAQ</strong> di atas.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: PENGUMUMAN -->
        <div class="tab-pane fade" id="announcement" role="tabpanel">
            <div class="card border-0 rounded-4 shadow-sm p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-megaphone-fill text-warning"></i> Papan Pengumuman Berjalan (Marquee)
                        </h5>
                        <small class="text-muted">Muncul sebagai pita pengumuman di bagian paling atas halaman publik</small>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Judul Pengumuman</label>
                        <input class="form-control" name="announcement_title" value="{{ $settings['announcement_title'] ?? '' }}" placeholder="Pengumuman Penting PPDB">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status Pengumuman</label>
                        <select class="form-select" name="announcement_active" data-testid="announcement-active">
                            <option value="1" @selected(($settings['announcement_active'] ?? '1')==='1')>🟢 Aktif (Tampilkan)</option>
                            <option value="0" @selected(($settings['announcement_active'] ?? '1')==='0')>⚪ Nonaktif (Sembunyikan)</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Daftar Isi Pengumuman <span class="text-danger">*</span></label>
                        <textarea class="form-control" rows="5" name="announcement_items" data-testid="announcement-items" placeholder="Gelombang 1 dibuka sampai 30 November&#10;Diskon uang pangkal 10% bagi pendaftar awal">{{ $settings['announcement_items'] ?? '' }}</textarea>
                        <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Tulis <b>satu pengumuman per baris</b> (gunakan tombol Enter untuk baris berikutnya).</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 4: WHATSAPP -->
        <div class="tab-pane fade" id="whatsapp" role="tabpanel">
            <div class="card border-0 rounded-4 shadow-sm p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-whatsapp text-success"></i> Integrasi Notifikasi WhatsApp
                        </h5>
                        <small class="text-muted">Konfigurasi pesan konfirmasi pendaftaran dan panggilan observasi ke nomor orang tua</small>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kode Negara Default</label>
                        <div class="input-group">
                            <span class="input-group-text">+</span>
                            <input class="form-control" name="wa_country_code" value="{{ $settings['wa_country_code'] ?? '62' }}">
                        </div>
                        <small class="text-muted">Contoh: 62 untuk Indonesia</small>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Metode Pengiriman (Driver)</label>
                        <select class="form-select" name="wa_driver" data-testid="wa-driver" onchange="toggleWaToken(this.value)">
                            <option value="link" @selected(($settings['wa_driver'] ?? 'link')==='link')>🔗 Link Manual (wa.me) — Gratis & Fleksibel</option>
                            <option value="fonnte" @selected(($settings['wa_driver'] ?? 'link')==='fonnte')>⚡ Fonnte API — Otomatis & Terjadwal</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Token API Fonnte</label>
                        <input type="password" class="form-control" name="wa_fonnte_token" id="wa_fonnte_token" placeholder="Masukkan token fonnte.com" value="{{ $settings['wa_fonnte_token'] ?? '' }}">
                        <small class="text-muted">Diperlukan jika memilih metode Fonnte API</small>
                    </div>
                </div>

                <div class="p-3 rounded-3" style="background:#FAF7FC;border:1px solid #ECE3F5;">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-shield-check text-success me-1"></i>Perbedaan Metode:</h6>
                    <ul class="text-muted small mb-0 ps-3 d-flex flex-column gap-1">
                        <li><b>Link Manual (wa.me):</b> Admin cukup mengklik tombol WA di dashboard pendaftaran untuk langsung membuka WhatsApp Web / Aplikasi WA dengan pesan yang sudah terisi otomatis. Sangat aman dan tanpa biaya langganan API.</li>
                        <li><b>Fonnte API:</b> Membutuhkan akun berbayar di fonnte.com untuk mengirimkan pesan otomatis langsung di latar belakang ke nomor orang tua.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- TAB 5: KONTAK -->
        <div class="tab-pane fade" id="contact" role="tabpanel">
            <div class="card border-0 rounded-4 shadow-sm p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-telephone-inbound text-primary"></i> Kontak & Lokasi Sekretariat PPDB
                        </h5>
                        <small class="text-muted">Kontak ini akan ditampilkan pada footer halaman publik dan lembar bukti pendaftaran</small>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nomor Telepon / WhatsApp CS</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                            <input class="form-control" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" placeholder="0812-3456-7890">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Alamat Email Resmi</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input class="form-control" type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" placeholder="info@alazharcairoplg.sch.id">
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat Lengkap Kantor Sekretariat</label>
                        <textarea class="form-control" rows="3" name="contact_address" placeholder="Jl. Jend. Sudirman KM. 3, Palembang, Sumatera Selatan">{{ $settings['contact_address'] ?? '' }}</textarea>
                        <small class="text-muted d-block mt-1"><i class="bi bi-info-circle me-1"></i>Tekan <strong>Enter</strong> untuk membuat baris baru jika memiliki lebih dari 1 cabang/kampus.</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 6: SLIDER FOTO HERO -->
        <div class="tab-pane fade" id="slider-content" role="tabpanel">
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold mb-1 text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-images text-azhar"></i> Kelola Foto Slider Landing Page
                        </h5>
                        <p class="text-muted small mb-0">Foto-foto ini akan berganti secara otomatis di bagian Hero halaman depan. Anda dapat mengunggah foto baru, mengatur urutan, dan menambahkan keterangan (caption).</p>
                    </div>
                    <div>
                        <button type="button" class="btn btn-azhar rounded-3 px-3 shadow-xs" data-bs-toggle="modal" data-bs-target="#modalAddSlider">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Foto Slider
                        </button>
                    </div>
                </div>

                @if($sliders->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-image fs-1 d-block mb-2 text-secondary opacity-50"></i>
                        <p class="mb-2">Belum ada foto slider yang ditambahkan.</p>
                        <button type="button" class="btn btn-sm btn-outline-azhar rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalAddSlider">
                            <i class="bi bi-plus-circle me-1"></i> Unggah Foto Pertama
                        </button>
                    </div>
                @else
                    <div class="table-responsive mt-2">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 70px;">Urutan</th>
                                    <th style="width: 140px;">Foto</th>
                                    <th>Keterangan (Caption)</th>
                                    <th style="width: 120px;" class="text-center">Status</th>
                                    <th style="width: 130px;" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sliders as $s)
                                    <tr>
                                        <td>
                                            <span class="badge bg-light text-dark border px-2 py-1 font-monospace fs-6">#{{ $s->sort_order }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ asset($s->image_path) }}" target="_blank" title="Klik untuk perbesar">
                                                <img src="{{ asset($s->image_path) }}" alt="{{ $s->caption ?? 'Slide' }}" class="rounded-3 shadow-2xs border" style="width: 110px; height: 68px; object-fit: cover;">
                                            </a>
                                        </td>
                                        <td>
                                            @if($s->caption)
                                                <div class="fw-semibold text-dark">{{ $s->caption }}</div>
                                                <small class="text-muted"><i class="bi bi-card-text me-1"></i>Tampil sebagai label kecil di sudut foto</small>
                                            @else
                                                <span class="text-muted fst-italic small"><i class="bi bi-dash-circle me-1"></i>Tanpa keterangan foto</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($s->is_active)
                                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                    <i class="bi bi-check-circle me-1"></i>Aktif
                                                </span>
                                            @else
                                                <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">
                                                    <i class="bi bi-eye-slash me-1"></i>Nonaktif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-2 px-2" title="Edit Slide"
                                                    onclick="editSlider({{ json_encode($s) }})">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger rounded-2 px-2" title="Hapus Slide"
                                                    onclick="deleteSlider('{{ route('admin.sliders.destroy', $s) }}', '{{ addslashes($s->caption ?? 'Foto Slide #' . $s->sort_order) }}')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- TAB 7: KELOLA FAQ -->
        <div class="tab-pane fade" id="faq-content" role="tabpanel">
            <div class="card border-0 rounded-4 shadow-sm p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-question-diamond-fill text-azhar"></i> Manajemen Pertanyaan Umum (FAQ)
                        </h5>
                        <small class="text-muted">Kelola daftar tanya jawab yang tampil pada halaman <code>/faq</code> secara dinamis dan interaktif</small>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('info.faq') }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-3 px-3">
                            <i class="bi bi-eye me-1"></i> Lihat Halaman FAQ
                        </a>
                        <button type="button" class="btn btn-sm btn-azhar rounded-3 px-3 shadow-xs" data-bs-toggle="modal" data-bs-target="#modalAddFaq">
                            <i class="bi bi-plus-circle me-1"></i> Tambah FAQ Baru
                        </button>
                    </div>
                </div>

                @if($faqs->isEmpty())
                    <div class="text-center py-5 rounded-4 p-4" style="background:#FAF7FC;border:1px dashed #D8B4FE;">
                        <i class="bi bi-patch-question display-4 text-muted opacity-50 mb-3 d-block"></i>
                        <h6 class="fw-bold text-dark">Belum ada daftar FAQ</h6>
                        <p class="text-muted small mb-3">Tambahkan pertanyaan yang sering diajukan oleh calon wali murid agar mudah ditemukan di web.</p>
                        <button type="button" class="btn btn-sm btn-azhar rounded-pill px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalAddFaq">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Pertanyaan Pertama
                        </button>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-muted small text-uppercase">
                                <tr>
                                    <th style="width: 50px;">Urut</th>
                                    <th style="width: 140px;">Kategori</th>
                                    <th>Pertanyaan & Jawaban</th>
                                    <th style="width: 110px;" class="text-center">Status</th>
                                    <th style="width: 120px;" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($faqs as $f)
                                    <tr>
                                        <td>
                                            <span class="badge bg-light text-dark border px-2 py-1 font-monospace">{{ $f->sort_order }}</span>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill bg-light text-dark border px-2.5 py-1 fw-medium">{{ $f->category }}</span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark mb-1 d-flex align-items-center gap-1.5">
                                                <i class="bi bi-question-circle text-primary flex-shrink-0"></i>
                                                <span>{{ $f->question }}</span>
                                            </div>
                                            <div class="small text-secondary text-truncate" style="max-width: 520px;">
                                                {{ Str::limit($f->answer, 110) }}
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if($f->is_active)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill">
                                                    <i class="bi bi-check-circle me-0.5"></i> Aktif
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 rounded-pill">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-primary rounded-2 px-2" title="Edit FAQ"
                                                    onclick="editFaq({{ json_encode($f) }})">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger rounded-2 px-2" title="Hapus FAQ"
                                                    onclick="deleteFaq('{{ route('admin.faqs.destroy', $f) }}', '{{ addslashes($f->question) }}')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end mt-4 mb-4">
        <button type="submit" class="btn btn-azhar px-4 py-2 rounded-3 shadow-xs">
            <i class="bi bi-save me-1"></i> Simpan Semua Pengaturan
        </button>
    </div>
</form>

<!-- Form Hapus Tersembunyi (Anti Form Nesting) -->
<form id="deleteSliderForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

<form id="deleteFaqForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

<!-- Modal Tambah Slider -->
<div class="modal fade" id="modalAddSlider" tabindex="-1" aria-labelledby="modalAddSliderLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('admin.sliders.save') }}" enctype="multipart/form-data" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="modalAddSliderLabel"><i class="bi bi-plus-circle text-azhar me-1"></i> Tambah Foto Slider</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih File Foto <span class="text-danger">*</span></label>
                    <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp" required>
                    <small class="text-muted d-block mt-1">Disarankan format landscape (rasio 16:9 atau sekitar 800x500px). Maksimal 3 MB.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan Foto (Caption)</label>
                    <input type="text" name="caption" class="form-control" placeholder="Contoh: Gedung Kampus Sudirman" maxlength="150">
                    <small class="text-muted d-block mt-1"><i class="bi bi-info-circle me-1"></i>Keterangan akan tampil kecil & rapi di sudut foto pada landing page.</small>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label fw-semibold">Urutan Tampil</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ ($sliders->max('sort_order') ?? 0) + 1 }}" min="0" max="999">
                    </div>
                    <div class="col-6 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="is_active" id="add_slider_active" value="1" checked>
                            <label class="form-check-label fw-semibold" for="add_slider_active">Tampilkan di Web</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-outline-secondary rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-azhar rounded-3 px-4"><i class="bi bi-upload me-1"></i> Unggah Foto</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Slider -->
<div class="modal fade" id="modalEditSlider" tabindex="-1" aria-labelledby="modalEditSliderLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('admin.sliders.save') }}" enctype="multipart/form-data" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <input type="hidden" name="id" id="edit_slider_id">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="modalEditSliderLabel"><i class="bi bi-pencil-square text-azhar me-1"></i> Edit Foto Slider</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <div class="mb-3 text-center">
                    <img id="edit_slider_preview" src="" alt="Preview" class="rounded-3 border shadow-2xs w-100" style="max-height: 180px; object-fit: cover;">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Ganti Foto (Opsional)</label>
                    <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
                    <small class="text-muted d-block mt-1">Kosongkan jika tidak ingin mengganti file foto.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan Foto (Caption)</label>
                    <input type="text" name="caption" id="edit_slider_caption" class="form-control" placeholder="Contoh: Gedung Kampus Sudirman" maxlength="150">
                    <small class="text-muted d-block mt-1"><i class="bi bi-info-circle me-1"></i>Keterangan akan tampil kecil & rapi di sudut foto pada landing page.</small>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label fw-semibold">Urutan Tampil</label>
                        <input type="number" name="sort_order" id="edit_slider_sort" class="form-control" min="0" max="999">
                    </div>
                    <div class="col-6 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="is_active" id="edit_slider_active" value="1">
                            <label class="form-check-label fw-semibold" for="edit_slider_active">Tampilkan di Web</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-outline-secondary rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-azhar rounded-3 px-4"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah FAQ -->
<div class="modal fade" id="modalAddFaq" tabindex="-1" aria-labelledby="modalAddFaqLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form method="POST" action="{{ route('admin.faqs.save') }}" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="modalAddFaqLabel"><i class="bi bi-plus-circle text-azhar me-1"></i> Tambah Pertanyaan FAQ Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Kategori FAQ <span class="text-danger">*</span></label>
                        <input type="text" name="category" class="form-control" list="faqCategoriesList" placeholder="Pilih atau ketik kategori baru (misal: Pendaftaran, Observasi, Biaya)" required value="Pendaftaran">
                        <datalist id="faqCategoriesList">
                            <option value="Pendaftaran">
                            <option value="Observasi & Syarat">
                            <option value="Aturan Usia">
                            <option value="Biaya & Pembayaran">
                            <option value="Fasilitas & Program">
                            <option value="Umum">
                        </datalist>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Urutan Tampil</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ ($faqs->max('sort_order') ?? 0) + 1 }}" min="0" max="999">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Pertanyaan (Question) <span class="text-danger">*</span></label>
                        <input type="text" name="question" class="form-control" placeholder="Contoh: Apakah bisa mendaftar jika belum cukup umur?" required maxlength="255">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Jawaban (Answer) <span class="text-danger">*</span></label>
                        <textarea name="answer" rows="5" class="form-control" placeholder="Tuliskan jawaban yang jelas dan informatif bagi orang tua..." required></textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="add_faq_active" value="1" checked>
                            <label class="form-check-label fw-semibold" for="add_faq_active">Aktifkan & Tampilkan di Halaman FAQ</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-outline-secondary rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-azhar rounded-3 px-4"><i class="bi bi-save me-1"></i> Simpan FAQ</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit FAQ -->
<div class="modal fade" id="modalEditFaq" tabindex="-1" aria-labelledby="modalEditFaqLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form method="POST" action="{{ route('admin.faqs.save') }}" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <input type="hidden" name="id" id="edit_faq_id">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="modalEditFaqLabel"><i class="bi bi-pencil-square text-azhar me-1"></i> Edit Pertanyaan FAQ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Kategori FAQ <span class="text-danger">*</span></label>
                        <input type="text" name="category" id="edit_faq_category" class="form-control" list="faqCategoriesList" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Urutan Tampil</label>
                        <input type="number" name="sort_order" id="edit_faq_sort" class="form-control" min="0" max="999">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Pertanyaan (Question) <span class="text-danger">*</span></label>
                        <input type="text" name="question" id="edit_faq_question" class="form-control" required maxlength="255">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Jawaban (Answer) <span class="text-danger">*</span></label>
                        <textarea name="answer" id="edit_faq_answer" rows="5" class="form-control" required></textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="edit_faq_active" value="1">
                            <label class="form-check-label fw-semibold" for="edit_faq_active">Aktifkan & Tampilkan di Halaman FAQ</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-outline-secondary rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-azhar rounded-3 px-4"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function toggleWaToken(driver) {
    const input = document.getElementById('wa_fonnte_token');
    if (driver === 'fonnte') {
        input.removeAttribute('disabled');
        input.focus();
    }
}

function editSlider(item) {
    document.getElementById('edit_slider_id').value = item.id;
    document.getElementById('edit_slider_preview').src = '{{ asset('') }}' + item.image_path.replace(/^\/+/, '');
    document.getElementById('edit_slider_caption').value = item.caption || '';
    document.getElementById('edit_slider_sort').value = item.sort_order;
    document.getElementById('edit_slider_active').checked = !!item.is_active;

    const modal = new bootstrap.Modal(document.getElementById('modalEditSlider'));
    modal.show();
}

function deleteSlider(url, caption) {
    if (confirm('Apakah Anda yakin ingin menghapus foto slider "' + caption + '"?')) {
        const form = document.getElementById('deleteSliderForm');
        form.action = url;
        form.submit();
    }
}

function editFaq(item) {
    document.getElementById('edit_faq_id').value = item.id;
    document.getElementById('edit_faq_category').value = item.category || 'Umum';
    document.getElementById('edit_faq_question').value = item.question || '';
    document.getElementById('edit_faq_answer').value = item.answer || '';
    document.getElementById('edit_faq_sort').value = item.sort_order;
    document.getElementById('edit_faq_active').checked = !!item.is_active;

    const modal = new bootstrap.Modal(document.getElementById('modalEditFaq'));
    modal.show();
}

function deleteFaq(url, question) {
    if (confirm('Apakah Anda yakin ingin menghapus FAQ:\n"' + question + '"?')) {
        const form = document.getElementById('deleteFaqForm');
        form.action = url;
        form.submit();
    }
}

// Persist active tab across page reloads
document.addEventListener('DOMContentLoaded', function () {
    const hash = window.location.hash;
    if (hash) {
        const triggerEl = document.querySelector('button[data-bs-target="' + hash + '"]');
        if (triggerEl) {
            bootstrap.Tab.getOrCreateInstance(triggerEl).show();
        }
    }
    const tabButtons = document.querySelectorAll('button[data-bs-toggle="pill"]');
    tabButtons.forEach(btn => {
        btn.addEventListener('shown.bs.tab', function (e) {
            const target = e.target.getAttribute('data-bs-target');
            if (target) history.replaceState(null, null, target);
        });
    });
});
</script>
@endpush
@endsection
