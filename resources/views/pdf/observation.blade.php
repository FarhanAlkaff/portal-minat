<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Panggilan Observasi - {{ $reg->registration_number }}</title>
    <style>
        @page {
            margin: 28px 36px;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #241D2B;
            line-height: 1.5;
            background: #ffffff;
            margin: 0;
            padding: 0;
        }
        .wrap {
            border: 1.5px solid #D8B4FE;
            padding: 20px 24px;
            border-radius: 6px;
        }
        .header-tbl {
            width: 100%;
            border-collapse: collapse;
        }
        .header-tbl td {
            vertical-align: middle;
        }
        .logo-cell {
            width: 58px;
        }
        .logo-box {
            width: 50px;
            height: 50px;
            background: #F3E8FF;
            border: 1.5px solid #9333EA;
            border-radius: 8px;
            text-align: center;
            line-height: 50px;
            font-weight: bold;
            color: #6B2D8C;
            font-size: 16px;
        }
        .title-cell {
            padding-left: 10px;
        }
        .title-cell h1 {
            color: #3A154F;
            margin: 0;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 0.04em;
        }
        .title-cell .meta {
            color: #6B7280;
            font-size: 8.5px;
            margin-top: 2px;
        }
        .qr-cell {
            width: 76px;
            text-align: right;
        }
        .qr-cell img {
            width: 66px;
            height: 66px;
            border: 1px solid #D8B4FE;
            padding: 2px;
            border-radius: 4px;
        }
        .header-divider {
            border: none;
            border-top: 2.5px solid #3A154F;
            margin: 8px 0 16px 0;
        }
        .doc-title {
            text-align: center;
            font-size: 13.5px;
            letter-spacing: 0.08em;
            margin: 12px 0 16px;
            color: #3A154F;
            font-weight: bold;
            text-transform: uppercase;
        }
        table.info-tbl {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0 14px;
            background: #FAF7FD;
            border: 1px solid #E4DCF2;
            border-radius: 6px;
            padding: 8px 12px;
        }
        table.info-tbl td {
            padding: 4px 6px;
            vertical-align: top;
            font-size: 10px;
        }
        .lbl {
            color: #5A5565;
            width: 28%;
        }
        .val {
            font-weight: bold;
            color: #241D2B;
        }
        .note-box {
            background: #FFFBEB;
            border-left: 3px solid #F59E0B;
            padding: 6px 10px;
            border-radius: 4px;
            margin: 10px 0;
            font-size: 9px;
            color: #78350F;
        }
        .signature-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-top: 28px;
        }
        .signature-tbl td {
            vertical-align: top;
            font-size: 10px;
        }
        .sig-space {
            height: 52px;
        }
        .sig-line {
            border-top: 1px solid #3A154F;
            padding-top: 3px;
            font-weight: bold;
            color: #241D2B;
            display: inline-block;
            width: 220px;
        }
        .foot {
            position: fixed;
            bottom: -10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #8C8696;
            border-top: 0.5px solid #E8E0F2;
            padding-top: 3px;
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

    <table class="header-tbl">
        <tr>
            <td class="logo-cell">
                @if($logo && file_exists(public_path($logo)))
                    <img src="{{ public_path($logo) }}" style="width:50px;height:50px;object-fit:contain;">
                @else
                    <div class="logo-box">AZ</div>
                @endif
            </td>
            <td class="title-cell">
                <h1>AL-AZHAR CAIRO PALEMBANG</h1>
                <div class="meta">{{ $cleanAddress }} · Portal Minat (PORMIN)</div>
            </td>
            <td class="qr-cell">
                <img src="data:image/svg+xml;base64,{{ $qr }}"><br>
                <span style="font-size:7.5px;color:#6B7280;">Scan Validasi</span>
            </td>
        </tr>
    </table>
    <hr class="header-divider">

    <div class="doc-title">Surat Panggilan Observasi Murid Baru</div>

    <p style="margin: 0 0 6px 0;">Kepada Yth.<br><strong>Orang Tua / Wali dari Calon Murid:</strong></p>

    <table class="info-tbl">
        <tr>
            <td class="lbl">Nama Calon Murid</td>
            <td class="val">: <strong>{{ $reg->full_name }}</strong></td>
        </tr>
        <tr>
            <td class="lbl">Nomor Pendaftaran</td>
            <td class="val">: <span style="font-family:monospace; color:#3A154F;">{{ $reg->registration_number }}</span></td>
        </tr>
        <tr>
            <td class="lbl">Grade & Tahun Ajaran</td>
            <td class="val">: {{ $reg->grade?->code }} ({{ $reg->grade?->name }}) · TA {{ $reg->academicYear?->name }}</td>
        </tr>
        <tr>
            <td class="lbl">Kampus</td>
            <td class="val">: {{ $reg->campus?->name ?? 'Al-Azhar Cairo Palembang' }}</td>
        </tr>
    </table>

    <p style="margin: 10px 0 6px 0;">Dengan hormat, kami mengundang Bapak/Ibu beserta calon murid untuk menghadiri tahapan observasi dan wawancara pada:</p>

    <table class="info-tbl" style="background:#F0FDF4; border-color:#BBF7D0;">
        <tr>
            <td class="lbl" style="color:#166534;">Hari, Tanggal</td>
            <td class="val" style="color:#14532D;">: {{ \Carbon\Carbon::parse($reg->observation_date)->translatedFormat('l, d F Y') }}</td>
        </tr>
        <tr>
            <td class="lbl" style="color:#166534;">Waktu / Jam</td>
            <td class="val" style="color:#14532D;">: {{ substr($reg->observation_time, 0, 5) }} WIB (Harap hadir 15 menit sebelumnya)</td>
        </tr>
        <tr>
            <td class="lbl" style="color:#166534;">Lokasi Observasi</td>
            <td class="val" style="color:#14532D;">: {{ $reg->observation_location }}</td>
        </tr>
        @if($reg->observation_room)
        <tr>
            <td class="lbl" style="color:#166534;">Ruangan</td>
            <td class="val" style="color:#14532D;">: {{ $reg->observation_room }}</td>
        </tr>
        @endif
    </table>

    @if($reg->observation_notes)
        <div class="note-box">
            <strong>Catatan Panitia:</strong> {{ $reg->observation_notes }}
        </div>
    @endif

    <p style="margin: 10px 0 4px 0;">Mohon membawa kelengkapan berkas fisik persyaratan pendaftaran serta bukti pendaftaran ini saat hadir ke lokasi. Atas perhatian dan kehadiran Bapak/Ibu, kami sampaikan terima kasih.</p>

    <table class="signature-tbl">
        <tr>
            <td style="width:50%;"></td>
            <td style="width:50%; text-align:right;">
                <div style="display:inline-block; text-align:left;">
                    Palembang, {{ now()->translatedFormat('d F Y') }}<br>
                    <strong>Panitia Penerimaan Murid Baru (PMB)</strong><br>
                    Al-Azhar Cairo Palembang
                    <div class="sig-space"></div>
                    <div class="sig-line">Bagian Administrasi & Observasi</div>
                </div>
            </td>
        </tr>
    </table>
</div>

<div class="foot">
    Dokumen Resmi PORMIN Al-Azhar Cairo Palembang · Dicetak: {{ now()->translatedFormat('d F Y H:i') }} WIB · Verifikasi: {{ url('/verify/'.$reg->verification_token) }}
</div>
</body>
</html>
