@extends('layouts.public')
@section('title', 'Bukti Pendaftaran - ' . $reg->registration_number)

@section('content')
    <div class="container py-4 py-md-5">
        <!-- Navigasi Balik -->
        <div class="d-flex align-items-center justify-content-between mb-3 text-muted small flex-wrap gap-2">
            <a href="{{ route('landing') }}"
                class="text-decoration-none text-secondary d-inline-flex align-items-center gap-1 hover-purple fw-medium">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
            <div class="text-muted d-none d-sm-block">
                <i class="bi bi-clock me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

        <!-- Alert Notifikasi Status Pendaftaran -->
        @if(session('duplicate'))
            <div class="card border-0 rounded-4 p-3 p-md-4 mb-4 shadow-xs"
                style="background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%); border-left: 5px solid #F59E0B !important;">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width:42px;height:42px;background:#FDE68A;color:#B45309;font-size:1.25rem;">
                        <i class="bi bi-info-circle-fill"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Data Calon Murid Sudah Terdaftar</h5>
                        <p class="mb-0 text-secondary small">
                            Calon murid atas nama <strong>{{ $reg->full_name }}</strong> sudah terdaftar di sistem PORMIN
                            Al-Azhar Cairo Palembang. Berikut adalah bukti pendaftaran resmi Anda.
                        </p>
                    </div>
                </div>
            </div>
        @elseif(session('success'))
            <div class="card border-0 rounded-4 p-3 p-md-4 mb-4 shadow-xs"
                style="background: linear-gradient(135deg, #F0FDF4 0%, #DCFCE7 100%); border-left: 5px solid #10B981 !important;">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width:42px;height:42px;background:#BBF7D0;color:#047857;font-size:1.25rem;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Alhamdulillah, Pendaftaran Berhasil!</h5>
                        <p class="mb-0 text-secondary small">
                            Pendaftaran calon murid baru ananda <strong>{{ $reg->full_name }}</strong> telah berhasil dicatat.
                            Simpan nomor registrasi atau unduh bukti pendaftaran PDF di bawah ini.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        @if($reg->status === 'Diterima')
            <!-- Card Pengumuman Resmi Diterima (Celebratory Hero Banner) -->
            <div class="card border-0 rounded-4 p-3 p-md-4 mb-3 shadow-sm position-relative overflow-hidden"
                style="background: linear-gradient(135deg, #FAF5FF 0%, #F5EEFA 100%); border: 1.5px solid #D8B4FE !important; box-shadow: 0 8px 20px -4px rgba(107, 45, 140, 0.1) !important;">
                <div style="position:absolute; top:-30px; right:-30px; width:120px; height:120px; background:radial-gradient(circle, rgba(167,139,250,0.2) 0%, transparent 70%); border-radius:50%; pointer-events:none;"></div>

                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2.5 position-relative">
                    <div class="d-flex align-items-start gap-2.5">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0 shadow-2xs mt-0.5"
                            style="width:42px; height:42px; background:linear-gradient(135deg, #10B981, #059669); font-size:1.25rem;">
                            <i class="bi bi-patch-check-fill"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-1.5 flex-wrap mb-1">
                                <span class="badge bg-success text-white px-2 py-0.5 rounded-pill fw-bold" style="font-size:0.68rem; letter-spacing:0.04em;">
                                    <i class="bi bi-check2-circle me-0.5"></i> RESMI DITERIMA
                                </span>
                                <button type="button" class="btn btn-sm btn-white border rounded-pill px-2 py-0.5 shadow-2xs d-inline-flex align-items-center gap-1 fw-semibold text-purple" id="btnConfettiTrigger" style="font-size:0.7rem; background:#fff; border-color:#E9D8FD !important; color:#6B2D8C;" title="Rayakan kelulusan!">
                                    <span>🎉 Rayakan Lagi</span>
                                </button>
                            </div>
                            <h5 class="fw-bold text-dark mb-1 fs-6" style="letter-spacing:-0.01em;">Selamat! Ananda Dinyatakan Resmi Diterima</h5>
                            <p class="text-secondary small mb-0 lh-sm" style="font-size:0.78rem;">
                                Data ananda telah terintegrasi ke <strong>Portal Siswa (PORSIS)</strong>. Silakan lengkapi formulir biodata murid lanjutan untuk buku induk sekolah.
                            </p>
                        </div>
                    </div>

                    <div class="w-100-mobile flex-shrink-0 pt-1 pt-md-0">
                        <a href="{{ route('porsis.form', $reg->registration_number) }}"
                            class="btn btn-azhar rounded-pill px-3.5 py-2 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100-mobile text-nowrap"
                            style="font-size:0.86rem; box-shadow: 0 4px 12px rgba(107, 45, 140, 0.22) !important;">
                            <i class="bi bi-pencil-square"></i>
                            <span>Lengkapi Biodata PORSIS</span>
                            <i class="bi bi-arrow-right d-none d-sm-inline"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Card Utama Bukti Pendaftaran -->
        <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden mb-4" style="border: 1px solid #ECE7F5 !important;">
            <!-- Top Colored Accent Bar -->
            <div style="height:6px; background:linear-gradient(90deg, #3A154F 0%, #6B2D8C 55%, #A78BFA 100%);"></div>

            <div class="p-3 p-sm-4 p-lg-5">
                <!-- Header Kartu Bukti Pendaftaran -->
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2.5 pb-3 pb-md-4 mb-3 mb-md-4 border-bottom">
                    <div class="flex-grow-1">
                        <div class="d-inline-flex align-items-center gap-1 px-2.5 py-0.5 rounded-pill small fw-semibold mb-1.5"
                            style="background:#F3E8FF; color:#6B2D8C; font-size:0.72rem; letter-spacing:0.04em;">
                            <i class="bi bi-patch-check-fill"></i> BUKTI PENDAFTARAN RESMI
                        </div>

                        <div class="reg-number-wrapper my-1.5">
                            <h1 class="reg-number-title mb-0" id="regNumberVal">{{ $reg->registration_number }}</h1>
                            <button type="button"
                                class="btn btn-outline-azhar btn-copy-number btn-sm rounded-pill px-2.5 py-1 d-inline-flex align-items-center gap-1 shadow-none"
                                id="btnCopyReg" onclick="copyRegistrationNumber('{{ $reg->registration_number }}')"
                                title="Salin Nomor Registrasi">
                                <i class="bi bi-copy" id="copyIcon"></i> <span id="copyText">Salin Nomor</span>
                            </button>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-1.5 mt-2">
                            <span class="fw-bold text-dark fs-6">{{ $reg->full_name }}</span>
                            <span class="badge rounded-pill bg-light text-dark border px-2 py-0.5 fw-medium" style="font-size:0.74rem;">{{ $reg->grade?->code ?? 'Grade' }}</span>
                            <span class="badge rounded-pill bg-light text-secondary border px-2 py-0.5 fw-medium" style="font-size:0.74rem;">TA {{ $reg->academicYear?->name ?? '-' }}</span>
                            <span class="status-pill status-{{ Str::slug($reg->status) }}"
                                data-testid="registration-status" style="font-size:0.74rem;">
                                <i class="bi bi-circle-fill me-1"
                                    style="font-size:0.42rem; vertical-align:middle;"></i>{{ $reg->status }}
                            </span>
                            @if($reg->age_validation_status === 'Belum Cukup Umur')
                                <span class="badge bg-warning text-dark border border-warning-subtle px-2 py-0.5" style="font-size:0.74rem;">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>Belum Cukup Umur
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Tombol Aksi Download / Cetak Dokumen (Bersih & Rapi tanpa duplikasi tombol) -->
                    <div class="d-flex flex-wrap gap-2 w-100-mobile align-items-center mt-2 mt-md-0">
                        <a href="{{ route('registration.pdf', $reg->registration_number) }}"
                            class="btn btn-download-action rounded-pill px-3.5 py-2 shadow-sm d-inline-flex align-items-center justify-content-center gap-2"
                            data-testid="btn-download-pdf">
                            <i class="bi bi-file-earmark-pdf-fill fs-5"></i>
                            <span>Download PDF</span>
                        </a>

                        @if($reg->observation_date)
                            <a href="{{ route('registration.observation-pdf', $reg->registration_number) }}"
                                class="btn btn-outline-success rounded-pill px-3 py-2 shadow-sm d-inline-flex align-items-center justify-content-center gap-2"
                                data-testid="btn-download-observation">
                                <i class="bi bi-file-earmark-text me-1"></i> Surat Observasi
                            </a>
                        @endif

                        @if($reg->observation_result_file)
                            <a href="{{ route('registration.observation-result-pdf', $reg->registration_number) }}"
                                class="btn btn-outline-primary rounded-pill px-3 py-2 shadow-sm d-inline-flex align-items-center justify-content-center gap-2"
                                data-testid="btn-download-observation-result">
                                <i class="bi bi-award-fill me-1"></i> Unduh SK Hasil Observasi
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Konten 2 Kolom Responsif -->
                <div class="row g-4">
                    <!-- Kolom Kiri: Ringkasan Pokok Calon Murid & Langkah Selanjutnya -->
                    <div class="col-lg-6">
                        <!-- Ringkasan Pendaftaran Pokok -->
                        <div class="card border-0 rounded-4 p-3 p-md-4 mb-4 shadow-xs bg-white"
                            style="border: 1px solid #ECE7F5 !important;">
                            <h5 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2">
                                <i class="bi bi-file-earmark-person text-purple"></i> Ringkasan Pendaftaran
                            </h5>

                            <div class="result-info-list">
                                <div class="result-info-row">
                                    <div class="result-info-label"><i class="bi bi-person"></i> Nama Calon Murid</div>
                                    <div class="result-info-value">{{ $reg->full_name }}</div>
                                </div>

                                <div class="result-info-row">
                                    <div class="result-info-label"><i class="bi bi-mortarboard"></i> Grade / Jenjang</div>
                                    <div class="result-info-value">{{ $reg->grade?->code }} — {{ $reg->grade?->name }}</div>
                                </div>

                                <div class="result-info-row">
                                    <div class="result-info-label"><i class="bi bi-building"></i> Kampus</div>
                                    <div class="result-info-value">{{ $reg->campus?->name ?? '-' }}</div>
                                </div>

                                <div class="result-info-row">
                                    <div class="result-info-label"><i class="bi bi-calendar-range"></i> Tahun Ajaran</div>
                                    <div class="result-info-value">{{ $reg->academicYear?->name ?? '-' }}</div>
                                </div>

                                <div class="result-info-row">
                                    <div class="result-info-label"><i class="bi bi-tags"></i> Kategori</div>
                                    <div class="result-info-value">{{ $reg->category?->name ?? 'Siswa Baru' }}</div>
                                </div>

                                <div class="result-info-row">
                                    <div class="result-info-label"><i class="bi bi-hourglass-split"></i> Usia saat Masuk
                                    </div>
                                    <div class="result-info-value">
                                        {{ $reg->age_years }} th {{ $reg->age_months }} bl
                                        <span class="text-muted fw-normal small d-block">(per
                                            {{ \Carbon\Carbon::parse($reg->age_reference_date)->translatedFormat('d M Y') }})</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Petunjuk Langkah Selanjutnya -->
                        <div class="card border-0 rounded-4 p-3 p-md-4 shadow-xs"
                            style="background:#FAF8FC; border: 1px solid #ECE7F5 !important;">
                            <h6 class="fw-bold mb-2 text-dark d-flex align-items-center gap-2">
                                <i class="bi bi-lightbulb-fill text-warning"></i> Langkah Selanjutnya
                            </h6>
                            <ul class="list-unstyled small text-muted mb-3 d-flex flex-column gap-2">
                                <li class="d-flex gap-2">
                                    <i class="bi bi-check2-circle text-purple flex-shrink-0 mt-0.5"></i>
                                    <span><strong>Simpan Bukti Registrasi:</strong> Unduh file PDF bukti pendaftaran untuk dicetak atau disimpan di HP Anda.</span>
                                </li>
                                <li class="d-flex gap-2">
                                    <i class="bi bi-check2-circle text-purple flex-shrink-0 mt-0.5"></i>
                                    <span><strong>Pantau WhatsApp:</strong> Pastikan kontak WhatsApp Anda aktif untuk informasi berkas dan jadwal observasi.</span>
                                </li>
                                <li class="d-flex gap-2">
                                    <i class="bi bi-check2-circle text-purple flex-shrink-0 mt-0.5"></i>
                                    <span><strong>Cek Berkala:</strong> Anda dapat memantau status setiap saat melalui menu <strong>Cek Pendaftaran</strong>.</span>
                                </li>
                            </ul>
                            <div class="d-flex flex-column gap-2 pt-2 border-top">
                                <a href="{{ route('registration.check') }}" class="btn btn-sm btn-outline-azhar rounded-pill text-center py-2">
                                    <i class="bi bi-search me-1"></i> Cek Status Pendaftaran Lain
                                </a>
                                <a href="{{ route('registration.create') }}" class="btn btn-sm btn-light rounded-pill text-center py-2 border text-secondary">
                                    <i class="bi bi-person-plus me-1"></i> Daftarkan Calon Siswa Baru
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Status, Timeline & Observasi -->
                    <div class="col-lg-6">
                        <!-- Status Terkini Card -->
                        <div class="card border-0 rounded-4 p-3 mb-4 shadow-xs" style="background: linear-gradient(135deg, #FAF7FD 0%, #F5EEFA 100%); border: 1.5px solid #E9D8FD !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="small fw-bold text-muted text-uppercase" style="letter-spacing:0.06em;">Status Saat Ini</span>
                                <span class="status-pill status-{{ Str::slug($reg->status) }} px-3 py-1">
                                    <i class="bi bi-circle-fill me-1" style="font-size:0.45rem; vertical-align:middle;"></i>{{ $reg->status }}
                                </span>
                            </div>
                            @php
                                $statusNotes = [
                                    'Terdaftar' => 'Pendaftaran online telah berhasil masuk ke sistem. Panitia sedang melakukan verifikasi berkas awal calon murid.',
                                    'Menunggu Validasi' => 'Berkas pendaftaran sedang dalam proses validasi oleh tim administrasi sekolah.',
                                    'Lolos Administrasi' => 'Berkas calon murid telah dinyatakan lengkap dan memenuhi syarat administrasi.',
                                    'Dipanggil Observasi' => 'Calon murid diundang untuk mengikuti observasi & wawancara sesuai jadwal tertera.',
                                    'Diterima' => 'Alhamdulillah! Calon murid dinyatakan resmi DITERIMA di Al-Azhar Cairo Palembang.',
                                    'Ditolak' => 'Mohon maaf, pendaftaran belum dapat diterima pada periode tahun ajaran ini.',
                                ];
                                $statusDesc = $statusNotes[$reg->status] ?? 'Data pendaftaran calon murid sedang diproses oleh panitia PMB.';
                            @endphp
                            <p class="small text-secondary mb-0">
                                <i class="bi bi-info-circle me-1 text-purple"></i> {{ $statusDesc }}
                            </p>
                        </div>

                        <!-- Jadwal Observasi (Jika Ada) -->
                        @if($reg->observation_date)
                            <div class="card border-0 rounded-4 p-3 p-md-4 mb-4 shadow-xs" style="background:#F0FDF4; border:1.5px solid #BBF7D0 !important;">
                                <h6 class="fw-bold mb-3 text-success d-flex align-items-center gap-2">
                                    <i class="bi bi-calendar-check-fill fs-5"></i> Jadwal Observasi Calon Siswa
                                </h6>
                                <div class="d-flex flex-column gap-2 small">
                                    <div class="d-flex justify-content-between flex-wrap gap-1">
                                        <span class="text-muted">Hari & Tanggal:</span>
                                        <strong class="text-dark">{{ \Carbon\Carbon::parse($reg->observation_date)->translatedFormat('l, d F Y') }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between flex-wrap gap-1">
                                        <span class="text-muted">Waktu:</span>
                                        <strong class="text-dark">{{ substr($reg->observation_time, 0, 5) }} WIB</strong>
                                    </div>
                                    <div class="d-flex justify-content-between flex-wrap gap-1">
                                        <span class="text-muted">Lokasi:</span>
                                        <strong class="text-dark text-end">{{ $reg->observation_location }}</strong>
                                    </div>
                                    @if($reg->observation_room)
                                        <div class="d-flex justify-content-between flex-wrap gap-1">
                                            <span class="text-muted">Ruangan:</span>
                                            <strong class="text-dark">{{ $reg->observation_room }}</strong>
                                        </div>
                                    @endif
                                    @if($reg->observation_notes)
                                        <div class="mt-2 p-2 rounded-3 bg-white border text-secondary small">
                                            <i class="bi bi-chat-left-dots me-1 text-success"></i> {{ $reg->observation_notes }}
                                        </div>
                                    @endif
                                </div>
                                <div class="mt-3">
                                    <a href="{{ route('registration.observation-pdf', $reg->registration_number) }}" class="btn btn-sm btn-success rounded-pill w-100 py-2 fw-semibold" data-testid="btn-download-observation">
                                        <i class="bi bi-file-earmark-arrow-down me-1"></i> Unduh Surat Observasi (PDF)
                                    </a>
                                </div>
                            </div>
                        @endif

                        <!-- Timeline Perkembangan Status -->
                        <div class="card border-0 rounded-4 p-3 p-md-4 mb-4 shadow-xs bg-white" style="border: 1px solid #ECE7F5 !important;">
                            <h6 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2">
                                <i class="bi bi-clock-history text-purple"></i> Riwayat Perkembangan
                            </h6>
                            <div class="result-timeline">
                                @foreach($reg->histories->sortBy('id') as $h)
                                    <div class="result-timeline-item">
                                        <div class="result-timeline-point"></div>
                                        <div class="result-timeline-body">
                                            <div class="fw-semibold text-dark">{{ $h->new_status }}</div>
                                            <div class="small text-muted"><i class="bi bi-calendar3 me-1"></i>{{ $h->created_at?->translatedFormat('d M Y, H:i') }} WIB</div>
                                            @if($h->note)
                                                <div class="small mt-1 p-2 rounded-3 bg-light border text-secondary">{{ $h->note }}</div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                                <div class="result-timeline-item is-current">
                                    <div class="result-timeline-point current"></div>
                                    <div class="result-timeline-body">
                                        <div class="small text-muted">Status saat ini: <strong class="text-purple">{{ $reg->status }}</strong></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('head')
        <style>
            .text-purple {
                color: var(--azhar-green) !important;
            }
            .hover-purple:hover {
                color: var(--azhar-green) !important;
            }
            .shadow-xs {
                box-shadow: 0 2px 10px rgba(107, 45, 140, 0.04);
            }

            /* Registration Number & Header */
            .reg-number-wrapper {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 0.75rem;
            }
            .reg-number-title {
                font-family: 'Instrument Sans', system-ui, sans-serif;
                font-size: clamp(1.6rem, 5vw, 2.35rem);
                font-weight: 800;
                color: var(--azhar-green-dark);
                letter-spacing: -0.02em;
                line-height: 1.15;
            }
            .btn-copy-number {
                font-size: 0.8rem;
                font-weight: 600;
                transition: all 0.2s ease;
            }
            .btn-copy-number:hover {
                background: #F3E8FF;
                color: var(--azhar-green-dark);
            }

            /* Main Download Button */
            .btn-download-action {
                min-width: 170px;
                font-weight: 700;
                background: linear-gradient(135deg, #6B2D8C 0%, #4A1566 100%) !important;
                color: #ffffff !important;
                border: none;
                box-shadow: 0 4px 14px rgba(107, 45, 140, 0.25);
                transition: transform 0.15s ease, box-shadow 0.15s ease;
            }
            .btn-download-action:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(107, 45, 140, 0.35) !important;
                color: #ffffff !important;
            }

            /* Structured Key-Value List */
            .result-info-list {
                display: flex;
                flex-direction: column;
                gap: 0.45rem;
            }
            .result-info-row {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                padding: 0.75rem 0.95rem;
                border-radius: 12px;
                background: #FFFFFF;
                border: 1px solid #F1EDF7;
                transition: background 0.15s ease, border-color 0.15s ease;
            }
            .result-info-row:nth-child(even) {
                background: #FAF8FD;
            }
            .result-info-row:hover {
                border-color: #D8B4FE;
            }
            .result-info-label {
                font-size: 0.875rem;
                color: #64748B;
                min-width: 155px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                gap: 0.45rem;
            }
            .result-info-label i {
                color: var(--azhar-green);
                opacity: 0.85;
            }
            .result-info-value {
                font-size: 0.925rem;
                font-weight: 600;
                color: #1F1626;
                text-align: right;
                word-break: break-word;
                margin-left: auto;
            }

            /* Vertical Timeline */
            .result-timeline {
                position: relative;
                padding-left: 1.5rem;
            }
            .result-timeline::before {
                content: "";
                position: absolute;
                top: 8px;
                bottom: 12px;
                left: 6px;
                width: 2px;
                background: #E9D8FD;
            }
            .result-timeline-item {
                position: relative;
                padding-bottom: 1.25rem;
            }
            .result-timeline-item:last-child {
                padding-bottom: 0;
            }
            .result-timeline-point {
                position: absolute;
                left: -1.5rem;
                top: 3px;
                width: 14px;
                height: 14px;
                border-radius: 50%;
                background: var(--azhar-green);
                border: 3px solid #FAF8FD;
                box-shadow: 0 0 0 2px #D8B4FE;
            }
            .result-timeline-point.current {
                background: #C084FC;
                box-shadow: 0 0 0 2px #E9D8FD;
            }
            .result-timeline-body {
                padding-left: 0.25rem;
            }

            /* Responsiveness for Mobile & Tablets (Lebih Clean, Rapi & Nyaman di HP) */
            @media (max-width: 575.98px) {
                .container {
                    padding-left: 0.85rem !important;
                    padding-right: 0.85rem !important;
                }
                .w-100-mobile {
                    width: 100% !important;
                }
                .w-100-mobile > a,
                .w-100-mobile > button {
                    width: 100% !important;
                }
                .p-3.p-sm-4.p-lg-5 {
                    padding: 1.15rem 1rem !important;
                }
                /* Baris data ringkasan tetap 1 baris yang rapi seperti struk digital */
                .result-info-row {
                    flex-direction: row !important;
                    justify-content: space-between !important;
                    align-items: center !important;
                    gap: 0.5rem !important;
                    padding: 0.55rem 0.75rem !important;
                }
                .result-info-label {
                    min-width: auto !important;
                    font-size: 0.76rem !important;
                    color: #64748B !important;
                    flex-shrink: 0 !important;
                }
                .result-info-value {
                    text-align: right !important;
                    font-size: 0.84rem !important;
                    margin-left: auto !important;
                    word-break: normal !important;
                }
                .reg-number-wrapper {
                    display: flex !important;
                    align-items: center !important;
                    justify-content: space-between !important;
                    gap: 0.5rem !important;
                }
                .reg-number-title {
                    font-size: 1.5rem !important;
                }
                .btn-copy-number {
                    font-size: 0.72rem !important;
                    padding: 0.25rem 0.65rem !important;
                }
                .btn-download-action {
                    font-size: 0.88rem !important;
                    padding: 0.6rem 1.25rem !important;
                }
            }

            /* Print Styles */
            @media print {
                .navbar, footer, .btn, .alert, .site-header {
                    display: none !important;
                }
                body, html {
                    background: #ffffff !important;
                }
                .card {
                    border: 1px solid #ccc !important;
                    box-shadow: none !important;
                }
            }
        </style>
    @endpush

    @push('scripts')
        @if($reg->status === 'Diterima')
            <!-- Canvas Confetti Library -->
            <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.4/dist/confetti.browser.min.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const colors = ['#6B2D8C', '#9333EA', '#10B981', '#F59E0B', '#38BDF8', '#F43F5E'];

                    function fireConfettiCelebration() {
                        if (typeof confetti !== 'function') return;

                        // Letupan singkat, padat, dan cepat bersih (~0.8 - 1 detik)
                        // 1. Tembakan kilat dari sisi kiri & kanan bersamaan
                        confetti({
                            particleCount: 26,
                            angle: 60,
                            spread: 55,
                            startVelocity: 42,
                            origin: { x: 0.05, y: 0.68 },
                            colors: colors,
                            ticks: 100,
                            decay: 0.92,
                            zIndex: 9999
                        });
                        confetti({
                            particleCount: 26,
                            angle: 120,
                            spread: 55,
                            startVelocity: 42,
                            origin: { x: 0.95, y: 0.68 },
                            colors: colors,
                            ticks: 100,
                            decay: 0.92,
                            zIndex: 9999
                        });

                        // 2. Satu letupan kecil di tengah setelah 120ms
                        setTimeout(function () {
                            confetti({
                                particleCount: 35,
                                spread: 80,
                                startVelocity: 32,
                                origin: { x: 0.5, y: 0.45 },
                                colors: colors,
                                ticks: 95,
                                decay: 0.91,
                                zIndex: 9999
                            });
                        }, 120);
                    }

                    // Auto-fire confetti saat halaman pertama dibuka (hanya sekejap ~1 detik)
                    setTimeout(fireConfettiCelebration, 200);

                    // Tombol rayakan ulang
                    const btnConfetti = document.getElementById('btnConfettiTrigger');
                    if (btnConfetti) {
                        btnConfetti.addEventListener('click', function (e) {
                            e.preventDefault();
                            fireConfettiCelebration();
                        });
                    }
                });
            </script>
        @endif

        <script>
            function copyRegistrationNumber(text) {
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(text).then(showCopiedNotification).catch(() => fallbackCopy(text));
                } else {
                    fallbackCopy(text);
                }
            }

            function fallbackCopy(text) {
                const tempInput = document.createElement("input");
                tempInput.style.position = "absolute";
                tempInput.style.left = "-9999px";
                tempInput.value = text;
                document.body.appendChild(tempInput);
                tempInput.select();
                try {
                    document.execCommand("copy");
                    showCopiedNotification();
                } catch (e) {
                    console.error("Gagal menyalin nomor:", e);
                }
                document.body.removeChild(tempInput);
            }

            function showCopiedNotification() {
                const btn = document.getElementById('btnCopyReg');
                const copyText = document.getElementById('copyText');
                const copyIcon = document.getElementById('copyIcon');
                if (!copyText || !copyIcon) return;

                const oldText = copyText.innerText;
                copyText.innerText = 'Tersalin!';
                copyIcon.className = 'bi bi-check-lg text-success';
                if (btn) {
                    btn.classList.remove('btn-outline-azhar');
                    btn.classList.add('btn-success', 'text-white');
                }

                setTimeout(() => {
                    copyText.innerText = oldText;
                    copyIcon.className = 'bi bi-copy';
                    if (btn) {
                        btn.classList.remove('btn-success', 'text-white');
                        btn.classList.add('btn-outline-azhar');
                    }
                }, 2200);
            }
        </script>
    @endpush
@endsection
