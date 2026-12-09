<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Bukti Pendaftaran - {{ $reg->registration_number }}</title>
    <style>
        @page {
            margin: 20px 26px 18px 26px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
            color: #241D2B;
            line-height: 1.38;
            background: #ffffff;
            margin: 0;
            padding: 0;
        }

        .wrap {
            border: 1.5px solid #D8B4FE;
            padding: 14px 18px;
            border-radius: 6px;
            background: #ffffff;
        }

        /* HEADER KOP */
        .header-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2px;
        }

        .header-tbl td {
            vertical-align: middle;
            padding: 0;
        }

        .logo-cell {
            width: 56px;
            text-align: left;
        }

        .logo-box {
            width: 48px;
            height: 48px;
            background: #F3E8FF;
            border: 1.5px solid #9333EA;
            border-radius: 8px;
            text-align: center;
            line-height: 48px;
            font-weight: bold;
            color: #6B2D8C;
            font-size: 15px;
        }

        .title-cell {
            padding-left: 10px !important;
        }

        .title-cell h1 {
            color: #3A154F;
            margin: 0;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 0.03em;
            line-height: 1.2;
        }

        .title-cell .doc-type {
            color: #6B2D8C;
            font-size: 10.5px;
            font-weight: bold;
            letter-spacing: 0.04em;
            margin-top: 2px;
        }

        .title-cell .sub-meta {
            color: #6B7280;
            font-size: 8.5px;
            margin-top: 2px;
        }

        .qr-cell {
            width: 74px;
            text-align: right;
        }

        .qr-box {
            display: inline-block;
            text-align: center;
        }

        .qr-box img {
            width: 64px;
            height: 64px;
            border: 1px solid #D8B4FE;
            padding: 2px;
            background: #ffffff;
            border-radius: 4px;
        }

        .qr-lbl {
            font-size: 7.5px;
            color: #6B7280;
            margin-top: 1px;
            text-align: center;
        }

        /* HEADER DIVIDER */
        .header-divider {
            border: none;
            border-top: 2px solid #3A154F;
            margin: 6px 0 8px 0;
        }

        /* SUMMARY BOX */
        .summary-box {
            background: #FAF7FD;
            border: 1px solid #E4DCF2;
            border-radius: 6px;
            padding: 7px 12px;
            margin-bottom: 8px;
        }

        .summary-header-tbl {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 1px dashed #D8B4FE;
            padding-bottom: 4px;
            margin-bottom: 5px;
        }

        .reg-num-lbl {
            font-size: 8px;
            color: #6B7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .reg-num-val {
            font-size: 13px;
            font-weight: bold;
            color: #3A154F;
            letter-spacing: 0.03em;
        }

        .status-pill {
            display: inline-block;
            background: #6B2D8C;
            color: #ffffff;
            padding: 2px 10px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 0.03em;
        }

        .summary-grid-tbl {
            width: 100%;
            border-collapse: collapse;
        }

        .summary-grid-tbl td {
            padding: 2px 3px;
            vertical-align: top;
            font-size: 9px;
        }

        .summary-lbl {
            color: #555260;
            width: 20%;
        }

        .summary-val {
            font-weight: bold;
            color: #241D2B;
            width: 30%;
        }

        /* SECTION TITLE */
        .sec-bar {
            background: #F4EEFB;
            border-left: 3.5px solid #6B2D8C;
            padding: 3px 8px;
            font-size: 9.5px;
            font-weight: bold;
            color: #3A154F;
            letter-spacing: 0.04em;
            margin: 8px 0 4px 0;
        }

        /* DATA TABLE */
        .data-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2px;
        }

        .data-tbl td {
            padding: 3px 5px;
            vertical-align: top;
            font-size: 9px;
            border-bottom: 0.5px solid #F1ECF8;
        }

        .data-tbl tr:last-child td {
            border-bottom: none;
        }

        .lbl-col {
            color: #5A5565;
            width: 19%;
        }

        .val-col {
            width: 31%;
            color: #1F1626;
        }

        .val-col strong {
            color: #3A154F;
        }

        /* NOTICE BOX */
        .notice-box {
            background: #FCFAFF;
            border: 1px solid #ECE4F7;
            border-left: 3px solid #6B2D8C;
            border-radius: 4px;
            padding: 5px 10px;
            margin-top: 8px;
            font-size: 8px;
            color: #4C4656;
            line-height: 1.35;
        }

        .notice-title {
            font-weight: bold;
            color: #3A154F;
            margin-bottom: 2px;
        }

        .notice-list {
            margin: 0;
            padding-left: 14px;
        }

        .notice-list li {
            margin-bottom: 1px;
        }

        /* SIGNATURE TABLE */
        .signature-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .signature-tbl td {
            width: 50%;
            vertical-align: top;
            font-size: 9px;
            padding: 0 4px;
        }

        .sig-space {
            height: 42px;
        }

        .sig-line {
            border-top: 1px solid #3A154F;
            padding-top: 3px;
            font-weight: bold;
            color: #241D2B;
            width: 195px;
        }

        .sig-sub {
            font-size: 8px;
            color: #6B7280;
            margin-top: 1px;
        }

        /* FOOTER */
        .foot {
            position: fixed;
            bottom: -10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 7.5px;
            color: #8C8696;
            border-top: 0.5px solid #E8E0F2;
            padding-top: 2px;
        }
    </style>
</head>

<body>
    <div class="wrap">
        @php
            $logo = \App\Models\InformationSetting::get('logo_path');
            $contactAddress = \App\Models\InformationSetting::get('contact_address') ?? 'Jl. Jend. Sudirman KM. 3, Palembang';
            $cleanAddress = trim(strip_tags(str_replace(['<br>', '<br/>', '<br />'], ' ', $contactAddress)));
        @endphp

        <!-- HEADER KOP SURAT -->
        <table class="header-tbl">
            <tr>
                <td class="logo-cell">
                    @if($logo && file_exists(public_path($logo)))
                        <img src="{{ public_path($logo) }}" style="width:48px;height:48px;object-fit:contain;">
                    @else
                        <div class="logo-box">AZ</div>
                    @endif
                </td>
                <td class="title-cell">
                    <h1>AL-AZHAR CAIRO PALEMBANG</h1>
                    <div class="doc-type">BUKTI PENDAFTARAN CALON MURID BARU</div>
                    <div class="sub-meta">Portal Minat (PORMIN) · {{ $reg->campus?->name ?? 'Kampus Al-Azhar Cairo' }} ·
                        TA {{ $reg->academicYear?->name ?? '-' }}</div>
                </td>
                <td class="qr-cell">
                    <div class="qr-box">
                        <img src="data:image/svg+xml;base64,{{ $qr }}">
                        <div class="qr-lbl">Scan Validasi</div>
                    </div>
                </td>
            </tr>
        </table>
        <hr class="header-divider">

        <!-- SUMMARY CARD (NOMOR PENDAFTARAN & STATUS) -->
        <div class="summary-box">
            <table class="summary-header-tbl">
                <tr>
                    <td>
                        <div class="reg-num-lbl">Nomor Registrasi Pendaftaran</div>
                        <div class="reg-num-val">{{ $reg->registration_number }}</div>
                    </td>
                    <td style="text-align:right; vertical-align:middle;">
                        <span class="status-pill">{{ $reg->status }}</span>
                        @if($reg->age_validation_status === 'Belum Cukup Umur')
                            <span style="display:inline-block; background:#FEF3C7; color:#92400E; border:1px solid #F59E0B; padding:2px 8px; border-radius:10px; font-size:8px; font-weight:bold; margin-left:4px;">
                                Belum Cukup Umur
                            </span>
                        @endif
                    </td>
                </tr>
            </table>
            <table class="summary-grid-tbl">
                <tr>
                    <td class="summary-lbl">Tanggal Daftar</td>
                    <td class="summary-val">
                        {{ ($reg->registered_at ?? $reg->created_at)?->translatedFormat('d F Y H:i') }} WIB
                    </td>
                    <td class="summary-lbl">Tahun Ajaran</td>
                    <td class="summary-val">{{ $reg->academicYear?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="summary-lbl">Grade / Jenjang</td>
                    <td class="summary-val">{{ $reg->grade?->code }} — {{ $reg->grade?->name }}</td>
                    <td class="summary-lbl">Pilihan Kampus</td>
                    <td class="summary-val">{{ $reg->campus?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="summary-lbl">Kategori Murid</td>
                    <td class="summary-val">{{ $reg->category?->name ?? 'Siswa Baru' }}</td>
                    <td class="summary-lbl">Usia per 01 Juli</td>
                    <td class="summary-val">{{ $reg->age_years }} Th {{ $reg->age_months }} Bl {{ $reg->age_days }} Hr
                    </td>
                </tr>
            </table>
        </div>

        <!-- SEKSI DATA CALON MURID -->
        <div class="sec-bar">DATA CALON MURID</div>
        <table class="data-tbl">
            <tr>
                <td class="lbl-col">Nama Lengkap</td>
                <td class="val-col"><strong>{{ $reg->full_name }}</strong></td>
                <td class="lbl-col">Nama Panggilan</td>
                <td class="val-col">{{ $reg->nickname ?: '-' }}</td>
            </tr>
            <tr>
                <td class="lbl-col">Jenis Kelamin</td>
                <td class="val-col">
                    {{ $reg->gender === 'L' ? 'Laki-Laki' : ($reg->gender === 'P' ? 'Perempuan' : $reg->gender) }}
                </td>
                <td class="lbl-col">NISN</td>
                <td class="val-col">{{ $reg->nisn ?: '-' }}</td>
            </tr>
            <tr>
                <td class="lbl-col">Tempat, Tgl Lahir</td>
                <td class="val-col">{{ $reg->birth_place }},
                    {{ \Carbon\Carbon::parse($reg->birth_date)->translatedFormat('d F Y') }}
                </td>
                <td class="lbl-col">Usia saat Masuk</td>
                <td class="val-col">{{ $reg->age_years }} Tahun {{ $reg->age_months }} Bulan {{ $reg->age_days }} Hari
                </td>
            </tr>
            <tr>
                <td class="lbl-col">Status Keluarga</td>
                <td class="val-col">{{ $reg->family_status ?: '-' }}</td>
                <td class="lbl-col">Anak Ke-</td>
                <td class="val-col">{{ $reg->child_order ? 'Anak ke-' . $reg->child_order : '-' }}</td>
            </tr>
            <tr>
                <td class="lbl-col">Asal Sekolah</td>
                <td class="val-col">{{ $reg->previous_school ?: '-' }}</td>
                <td class="lbl-col">No. HP / WhatsApp</td>
                <td class="val-col">{{ $reg->phone ?: '-' }}</td>
            </tr>
            <tr>
                <td class="lbl-col">Alamat Tinggal</td>
                <td colspan="3" class="val-col" style="width:81%;">{{ $reg->address ?: '-' }}</td>
            </tr>
        </table>

        <!-- SEKSI DATA ORANG TUA / WALI -->
        <div class="sec-bar">DATA ORANG TUA / WALI</div>
        <table class="data-tbl">
            <tr>
                <td class="lbl-col">Nama Ayah</td>
                <td class="val-col"><strong>{{ $reg->father_name ?: '-' }}</strong></td>
                <td class="lbl-col">Pekerjaan Ayah</td>
                <td class="val-col">{{ $reg->father_job ?: '-' }}</td>
            </tr>
            <tr>
                <td class="lbl-col">No. HP Ayah</td>
                <td class="val-col">{{ $reg->father_phone ?: '-' }}</td>
                <td class="lbl-col">Kakek dari Ayah</td>
                <td class="val-col">{{ $reg->grandfather_name ?: '-' }}</td>
            </tr>
            <tr>
                <td class="lbl-col">Nama Ibu</td>
                <td class="val-col"><strong>{{ $reg->mother_name ?: '-' }}</strong></td>
                <td class="lbl-col">Pekerjaan Ibu</td>
                <td class="val-col">{{ $reg->mother_job ?: '-' }}</td>
            </tr>
            <tr>
                <td class="lbl-col">No. HP Ibu</td>
                <td class="val-col">{{ $reg->mother_phone ?: '-' }}</td>
                <td class="lbl-col">Kontak Email</td>
                <td class="val-col">{{ $reg->parent_email ?: '-' }}</td>
            </tr>
        </table>

        <!-- PETUNJUK RESMI -->
        <div class="notice-box">
            <div class="notice-title">Petunjuk & Ketentuan Penting:</div>
            <ol class="notice-list">
                <li>Bukti pendaftaran ini merupakan dokumen resmi verifikasi awal pendaftaran murid baru di sistem
                    PORMIN.</li>
                <li>Mohon mencetak dan membawa dokumen bukti ini beserta berkas persyaratan administrasi saat
                    pelaksanaan observasi.</li>
                <li>Keaslian dokumen dapat diverifikasi secara daring dengan memindai kode QR di pojok kanan atas.</li>
            </ol>
        </div>

        <!-- TANDA TANGAN -->
        <table class="signature-tbl">
            <tr>
                <td>
                    Yang Menerima Pendaftaran,<br>
                    <span class="sig-sub">Panitia Penerimaan Murid Baru (PMB)</span>
                    <div class="sig-space"></div>
                    <div class="sig-line">Administrasi Sekolah</div>
                    <div class="sig-sub">Al-Azhar Cairo Palembang</div>
                </td>
                <td style="text-align:right;">
                    <div style="display:inline-block; text-align:left;">
                        Palembang, {{ now()->translatedFormat('d F Y') }}<br>
                        <span class="sig-sub">Yang Mendaftar (Orang Tua / Wali),</span>
                        <div class="sig-space"></div>
                        <div class="sig-line">(&nbsp; ......................................... &nbsp;)</div>
                        <div class="sig-sub">Tanda tangan & nama terang</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- FOOTER -->
    <div class="foot">
        Dokumen Resmi PORMIN Al-Azhar Cairo Palembang · Dicetak: {{ now()->translatedFormat('d F Y H:i') }} WIB ·
        Verifikasi: {{ url('/verify/' . $reg->verification_token) }}
    </div>
</body>

</html>