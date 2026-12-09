<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Keputusan - {{ $reg->registration_number }}</title>
    <style>
        @page {
            margin: 0;
        }
        body {
            font-family: DejaVu Serif, Georgia, serif;
            font-size: 9.5px;
            color: #1F2937;
            line-height: 1.42;
            margin: 0;
            padding: 0;
            background: #ffffff;
        }
        /* Kop Surat Atas */
        .top-banner {
            width: 100%;
            border-collapse: collapse;
            background: #1C1917;
            color: #ffffff;
        }
        .top-banner td {
            vertical-align: middle;
        }
        .banner-logo {
            width: 86px;
            padding: 10px 12px 10px 28px;
            background: #1C1917;
        }
        .banner-logo img {
            width: 56px;
            height: 56px;
            object-fit: contain;
        }
        .banner-logo-box {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 1.5px solid #D4AF37;
            text-align: center;
            line-height: 52px;
            font-weight: bold;
            color: #D4AF37;
            font-size: 14px;
            font-family: DejaVu Sans, sans-serif;
        }
        .banner-title {
            padding: 12px 28px 12px 14px;
            text-align: right;
            background: #9A7428;
            font-family: DejaVu Sans, sans-serif;
            font-size: 17px;
            font-weight: bold;
            color: #1C1917;
            line-height: 1.2;
        }
        .banner-accent {
            height: 4px;
            background: #D4AF37;
        }

        /* Isi Dokumen */
        .content {
            padding: 16px 38px 54px 38px;
        }
        .sk-head {
            text-align: center;
            margin-bottom: 10px;
        }
        .sk-head .sk-title {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.04em;
        }
        .sk-head .sk-unit {
            font-size: 10.5px;
            font-weight: bold;
        }
        .sk-head .sk-no {
            font-size: 9.5px;
            font-weight: bold;
            margin-top: 1px;
        }
        .sk-head .sk-about {
            font-size: 9.5px;
            font-weight: bold;
            margin-top: 4px;
        }
        .sk-head .sk-subject {
            font-size: 10px;
            font-weight: bold;
            margin-top: 1px;
        }

        /* Konsiderans */
        .kons-tbl {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0 6px 0;
        }
        .kons-tbl td {
            vertical-align: top;
            padding: 2px 0;
        }
        .kons-lbl {
            width: 15%;
        }
        .kons-sep {
            width: 3%;
            text-align: center;
        }
        .kons-val {
            width: 82%;
            text-align: justify;
        }

        .memutuskan {
            text-align: center;
            font-weight: bold;
            letter-spacing: 0.25em;
            margin: 8px 0 6px 0;
            font-size: 10px;
        }
        .menetapkan-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        .menetapkan-name {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .diktum-status {
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.35em;
            margin: 6px 0 8px 0;
        }

        /* Ketentuan List */
        .rules-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }
        .rules-tbl td {
            vertical-align: top;
            padding: 2px 0;
            text-align: justify;
        }
        .rule-no {
            width: 18px;
        }

        /* Tabel Rincian Biaya */
        .fee-tbl {
            width: 84%;
            margin: 4px 0 4px 28px;
            border-collapse: collapse;
            font-size: 9.2px;
        }
        .fee-tbl td {
            padding: 1.5px 2px;
        }
        .fee-letter {
            width: 16px;
        }
        .fee-name {
            width: 58%;
        }
        .fee-rp {
            width: 24px;
            text-align: left;
        }
        .fee-val {
            width: 90px;
            text-align: right;
            font-family: DejaVu Sans, sans-serif;
        }
        .fee-bold td {
            font-weight: bold;
            padding-top: 3px;
        }
        .fee-total-line {
            border-top: 1px solid #1F2937;
        }
        .fee-double-line {
            border-top: 1px solid #1F2937;
            border-bottom: 2px double #1F2937;
        }

        /* Tanda Tangan & Tembusan */
        .bottom-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        .bottom-tbl td {
            vertical-align: bottom;
        }
        .sig-box {
            width: 46%;
            font-size: 9.2px;
        }
        .sig-meta-tbl {
            border-collapse: collapse;
            margin-bottom: 2px;
        }
        .sig-meta-tbl td {
            padding: 0 2px;
        }
        .sig-area {
            position: relative;
            height: 54px;
            margin: 2px 0;
        }
        .sig-img {
            max-height: 52px;
            max-width: 150px;
            object-fit: contain;
        }
        .stamp-img {
            position: absolute;
            left: -26px;
            top: -10px;
            max-height: 68px;
            max-width: 68px;
            opacity: 0.82;
        }
        .sig-name {
            font-weight: bold;
            text-decoration: underline;
        }

        /* Footer Kop Bawah */
        .footer-kop {
            position: fixed;
            bottom: 14px;
            left: 38px;
            right: 38px;
            text-align: center;
            font-family: DejaVu Sans, sans-serif;
            color: #9A7428;
            border-top: 1px solid #E5D5B0;
            padding-top: 5px;
        }
        .footer-kop .fk-title {
            font-size: 11px;
            font-weight: bold;
        }
        .footer-kop .fk-addr {
            font-size: 9px;
            font-weight: bold;
        }
    </style>
</head>
<body>
@php
    $logo = \App\Models\InformationSetting::get('logo_path');
    $contactAddress = \App\Models\InformationSetting::get('contact_address') ?? 'Jl. Jend. Sudirman KM 3 Palembang';
    $cleanAddress = trim(strip_tags(str_replace(['<br>', '<br/>', '<br />'], ' ', $contactAddress)));
    $contactPhone = \App\Models\InformationSetting::get('contact_phone') ?: '0851 0009 8899, 0711-316500';

    $principalName = \App\Models\InformationSetting::get('principal_name') ?: 'Kepala Sekolah';
    $principalNip = \App\Models\InformationSetting::get('principal_nip');
    $principalSig = \App\Models\InformationSetting::get('principal_signature_path');
    $principalStamp = \App\Models\InformationSetting::get('principal_stamp_path');

    $gradeCode = $reg->grade?->code ?? 'PG-TK';
    $unitLabel = in_array(strtoupper($gradeCode), ['PG', 'TK', 'TK-A', 'TK-B', 'PG-TK'], true)
        ? 'PG-TK'
        : strtoupper($gradeCode);
    $unitUpper = strtoupper($unitLabel);

    $yearName = $reg->academicYear?->name ?? date('Y') . '/' . (date('Y') + 1);
    $startYear = $reg->academicYear?->start_year ?? date('Y');
    $obsDateText = $reg->observation_date
        ? \Carbon\Carbon::parse($reg->observation_date)->translatedFormat('d F Y')
        : now()->translatedFormat('d F Y');
    $issuedDateText = now()->translatedFormat('d F Y');

    $skNo = sprintf(
        '%03d/SK.NSE/PEND/%sIA CAIRO/%s/%s',
        $reg->id,
        $unitUpper,
        now()->format('m'),
        $startYear
    );

    $isPassed = $reg->status === 'Diterima' || $reg->status === 'Lulus Observasi' || $reg->observation_result === 'Lulus';
    $decisionNote = $reg->notes->first(fn($n) => in_array($n->note_type, ['Hasil Observasi', 'Keputusan', 'Hasil & Keputusan']));

    // Rekening tujuan dari ReregistrationFeeConfig
    $reregConfig = \App\Models\ReregistrationFeeConfig::resolveFor($reg->grade_id, $reg->campus_id);
    $bankName = $reregConfig?->bank_name ?: 'Bank Syariah Indonesia';
    $accountNo = $reregConfig?->account_number ?: '9999.6999.09';
    $accountHolder = $reregConfig?->account_holder ?: 'Al Azhar Cairo';

    // Rincian biaya SK dari InformationSetting
    $rawFeeItems = \App\Models\InformationSetting::get('sk_fee_items')
        ?: "Wakaf Pembangunan|7500000\nInfaq Pendidikan|4500000\nSeragam|1300000\nBuku Setahun + LK Setahun|1000000\nSPP Juli {$startYear}|900000";
    $feeItems = [];
    $feeSubtotal = 0;
    foreach (explode("\n", $rawFeeItems) as $line) {
        $line = trim($line);
        if ($line === '' || !str_contains($line, '|')) continue;
        [$itemName, $itemVal] = array_map('trim', explode('|', $line, 2));
        $numVal = (int) preg_replace('/\D+/', '', $itemVal);
        $feeItems[] = ['name' => $itemName, 'amount' => $numVal];
        $feeSubtotal += $numVal;
    }

    $discountLabel = \App\Models\InformationSetting::get('sk_discount_label') ?? 'Discount (25% dari Wakaf Pembangunan)';
    $discountAmount = (int) (\App\Models\InformationSetting::get('sk_discount_amount') ?? 1875000);
    if ($reregConfig && $reregConfig->amount > 0 && $feeSubtotal === 0) {
        $feeSubtotal = (int) $reregConfig->amount;
        $discountAmount = 0;
    }
    $feeTotal = max(0, $feeSubtotal - $discountAmount);

    $reregStart = \App\Models\InformationSetting::get('sk_rereg_start_date') ?: '20 Juli ' . $startYear;
    $reregEnd = \App\Models\InformationSetting::get('sk_rereg_end_date') ?: '29 Juli ' . $startYear;
    $campusAddr = $reg->campus?->address ? $reg->campus->address : $cleanAddress;
@endphp

<!-- Kop Surat Banner -->
<table class="top-banner">
    <tr>
        <td class="banner-logo">
            @if($logo && file_exists(public_path($logo)))
                <img src="{{ public_path($logo) }}">
            @else
                <div class="banner-logo-box">AZ</div>
            @endif
        </td>
        <td class="banner-title">
            {{ $unitLabel }} Islam Al-Azhar Cairo<br>Palembang
        </td>
    </tr>
</table>
<div class="banner-accent"></div>

<div class="content">
    <div class="sk-head">
        <div class="sk-title">SURAT KEPUTUSAN</div>
        <div class="sk-unit">KEPALA {{ $unitUpper }} ISLAM AL-AZHAR CAIRO PALEMBANG-INDONESIA</div>
        <div class="sk-no">NO : {{ $skNo }}</div>
        <div class="sk-about">Tentang</div>
        <div class="sk-subject">Penerimaan Calon Murid Baru {{ $unitLabel }} Tahun Pelajaran {{ $yearName }}</div>
    </div>

    <table class="kons-tbl">
        <tr>
            <td class="kons-lbl">Menimbang</td>
            <td class="kons-sep">:</td>
            <td class="kons-val">Hasil keputusan rapat Yayasan, Kepala Sekolah dan Panitia NSE {{ $unitLabel }} Islam Al-Azhar Cairo Palembang-Indonesia Tanggal {{ $obsDateText }}</td>
        </tr>
        <tr>
            <td class="kons-lbl">Membaca</td>
            <td class="kons-sep">:</td>
            <td class="kons-val">Petunjuk pelaksanaan dan petunjuk teknis tentang sistem penerimaan murid baru {{ $unitLabel }} Islam Al-Azhar Cairo Palembang-Indonesia</td>
        </tr>
        <tr>
            <td class="kons-lbl">Memeriksa</td>
            <td class="kons-sep">:</td>
            <td class="kons-val">Hasil Observasi Akhir Calon Murid Baru yang dilaksanakan Tanggal {{ $obsDateText }}</td>
        </tr>
    </table>

    <div class="memutuskan">MEMUTUSKAN</div>

    <table class="menetapkan-tbl">
        <tr>
            <td class="kons-lbl" style="vertical-align:middle;">Menetapkan</td>
            <td class="kons-sep" style="vertical-align:middle;">:</td>
            <td class="kons-val">
                <span class="menetapkan-name">{{ strtoupper($reg->full_name) }}</span>
                <span style="font-size:8.5px; color:#6B7280; font-family:monospace;">({{ $reg->registration_number }})</span>
            </td>
        </tr>
    </table>

    <div class="diktum-status">
        {{ $isPassed ? 'D I T E R I M A' : 'TIDAK DITERIMA' }}
    </div>

    @if($isPassed)
        <p style="margin: 0 0 4px 0;">
            Sebagai murid baru <strong>{{ $gradeCode }} Sekolah Islam Al-Azhar Cairo Palembang-Indonesia</strong> untuk Tahun Ajaran {{ $yearName }} dengan ketentuan sebagai berikut :
        </p>

        <table class="rules-tbl">
            <tr>
                <td class="rule-no">1.</td>
                <td>
                    Calon murid yang diterima segera melaporkan diri ke Panitia <em>New Student Enrollment (NSE)</em> <strong>{{ $gradeCode }} Sekolah Islam Al-Azhar Cairo Palembang-Indonesia</strong> dan <strong><u>menyelesaikan uang administrasi sekolah secara penuh</u></strong>, dengan perincian sebagai berikut :

                    @if(count($feeItems) > 0)
                        <table class="fee-tbl">
                            @foreach($feeItems as $idx => $item)
                                <tr>
                                    <td class="fee-letter">{{ chr(97 + $idx) }}.</td>
                                    <td class="fee-name">{{ $item['name'] }}</td>
                                    <td class="fee-rp">Rp</td>
                                    <td class="fee-val">{{ number_format($item['amount'], 0, ',', '.') }},-</td>
                                </tr>
                            @endforeach
                            <tr class="fee-bold">
                                <td></td>
                                <td>Total Pembayaran</td>
                                <td class="fee-rp fee-total-line">Rp.</td>
                                <td class="fee-val fee-total-line">{{ number_format($feeSubtotal, 0, ',', '.') }},-</td>
                            </tr>
                            @if($discountAmount > 0)
                                <tr>
                                    <td></td>
                                    <td><em>{{ $discountLabel }}</em></td>
                                    <td class="fee-rp">Rp.</td>
                                    <td class="fee-val">{{ number_format($discountAmount, 0, ',', '.') }},-</td>
                                </tr>
                            @endif
                            <tr class="fee-bold">
                                <td></td>
                                <td>Jumlah Pembayaran</td>
                                <td class="fee-rp fee-double-line">Rp.</td>
                                <td class="fee-val fee-double-line">{{ number_format($feeTotal, 0, ',', '.') }},-</td>
                            </tr>
                        </table>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="rule-no">2.</td>
                <td>
                    Batas dan waktu penyelesaian administrasi sekolah mulai tanggal <strong>{{ $reregStart }} – {{ $reregEnd }}</strong>. Apabila sampai dengan batas tersebut tidak mendaftar ulang / menyelesaikan keuangan, dianggap <strong><u>mengundurkan diri</u></strong>.
                </td>
            </tr>
            <tr>
                <td class="rule-no">3.</td>
                <td>
                    Persyaratan kelengkapan administrasi dapat diserahkan langsung ke bagian Administrasi <strong>{{ $unitLabel }} Islam Al-Azhar Cairo Palembang-Indonesia</strong> pada <strong>hari Senin – Jum'at mulai pukul 08.00 – 14.00 WIB.</strong>
                </td>
            </tr>
            <tr>
                <td class="rule-no">4.</td>
                <td>
                    Pembayaran melalui <strong>{{ $bankName }} No. Rek. {{ $accountNo }} atas nama. {{ $accountHolder }}.</strong>
                </td>
            </tr>
            <tr>
                <td class="rule-no">5.</td>
                <td>
                    Mohon bukti / salinan pembayaran lewat bank diserahkan ke bagian administrasi {{ $unitLabel }} Islam Al-Azhar Cairo Palembang-Indonesia paling akhir tanggal <strong>{{ $reregEnd }}</strong> dan <strong>membawa materai 10.000.</strong>
                </td>
            </tr>
            <tr>
                <td class="rule-no">6.</td>
                <td>
                    <strong>Uang pembayaran yang telah dilakukan tidak dapat ditarik kembali dengan alasan apapun.</strong>
                </td>
            </tr>
            <tr>
                <td class="rule-no">7.</td>
                <td>
                    Setelah melengkapi persyaratan administrasi, pengukuran baju seragam akan dikonfirmasi kembali oleh pihak sekolah.
                </td>
            </tr>
        </table>
    @else
        <p style="margin: 4px 0 8px 0; text-align: justify;">
            Sebagai calon murid baru <strong>{{ $gradeCode }} Sekolah Islam Al-Azhar Cairo Palembang-Indonesia</strong> untuk Tahun Ajaran {{ $yearName }} dinyatakan belum memenuhi kriteria kelulusan pada tahap observasi ini.
        </p>
        @if($decisionNote && $decisionNote->note)
            <p style="margin: 4px 0 8px 0; padding: 6px 10px; background: #FEF2F2; border-left: 3px solid #DC2626;">
                <strong>Catatan Penilaian:</strong> {{ $decisionNote->note }}
            </p>
        @endif
    @endif

    <p style="margin: 6px 0 0 20px;">
        Demikian surat keputusan ini dibuat, apabila ada kekeliruan akan ditinjau dan diadakan perbaikan.
    </p>

    <!-- Tanda Tangan & Tembusan -->
    <table class="bottom-tbl">
        <tr>
            <td style="width:54%; vertical-align:bottom;">
                <div style="margin-bottom:6px;">
                    <img src="data:image/svg+xml;base64,{{ $qr }}" style="width:46px;height:46px;">
                </div>
                <div style="font-size:8.5px; line-height:1.3;">
                    Tembusan :<br>
                    1. Ketua Yayasan<br>
                    2. Arsip
                </div>
            </td>
            <td class="sig-box">
                <table class="sig-meta-tbl">
                    <tr>
                        <td style="width:68px;">Ditetapkan di</td>
                        <td style="width:8px;">:</td>
                        <td>Palembang</td>
                    </tr>
                    <tr>
                        <td>Tanggal</td>
                        <td>:</td>
                        <td>{{ $issuedDateText }}</td>
                    </tr>
                </table>
                <div>
                    <strong>Kepala {{ $unitLabel }} Islam Al-Azhar Cairo</strong><br>
                    <strong>Palembang-Indonesia</strong>
                </div>
                <div class="sig-area">
                    @if($principalStamp && file_exists(public_path($principalStamp)))
                        <img src="{{ public_path($principalStamp) }}" class="stamp-img">
                    @endif
                    @if($principalSig && file_exists(public_path($principalSig)))
                        <img src="{{ public_path($principalSig) }}" class="sig-img">
                    @endif
                </div>
                <div class="sig-name">{{ $principalName }}</div>
                @if($principalNip)
                    <div style="font-size:8.5px; font-weight:bold;">{{ $principalNip }}</div>
                @endif
            </td>
        </tr>
    </table>
</div>

<div class="footer-kop">
    <div class="fk-title">{{ $unitLabel }} Islam Al-Azhar Cairo Palembang</div>
    <div class="fk-addr">{{ $campusAddr }} | Telp. {{ $contactPhone }}</div>
</div>
</body>
</html>
