<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Siswa PORSIS - {{ $student->full_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; background: #fff; }
        .sheet { max-width: 800px; margin: 0 auto; padding: 20px; }
        .kop-logo { width: 75px; height: auto; }
        .table-porsis td { padding: 4px 6px; font-size: 10.5pt; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            .sheet { padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
@php
    $formatIncome = function($val) {
        if (empty($val) || $val === '-' || $val === 'Rp. -') return '-';
        $digits = preg_replace('/\D/', '', (string)$val);
        return $digits !== '' ? 'Rp. ' . number_format((float)$digits, 0, ',', '.') : $val;
    };
@endphp
    <div class="sheet">
        <!-- Floating Print Actions -->
        <div class="no-print d-flex justify-content-between align-items-center mb-4 p-3 bg-light border rounded-3">
            <div><strong>Pratinjau Cetak Biodata Murid PORSIS</strong></div>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-primary btn-sm px-3">Cetak Dokumen</button>
                <button onclick="window.close()" class="btn btn-secondary btn-sm px-3">Tutup</button>
            </div>
        </div>

        <!-- Kop Surat -->
        <div class="text-center pb-2 mb-3 border-bottom border-dark border-2">
            <h5 class="fw-bold text-uppercase mb-0">YAYASAN PENDIDIKAN ISLAM AL-AZHAR CAIRO PALEMBANG</h5>
            <h6 class="fw-bold mb-1">PORTAL SISWA (PORSIS) — BUKU INDUK SISWA</h6>
            <div class="small" style="font-size: 9.5pt;">Kampus: {{ $student->campus?->name }} • Tahun Ajaran: {{ $student->academicYear?->name }} • Jenjang: {{ $student->grade?->name }}</div>
        </div>

        <!-- Header Identitas Singkat & Foto -->
        <div class="row align-items-center mb-3">
            <div class="col-8">
                <table class="table table-sm table-borderless table-porsis mb-0">
                    <tr><td style="width: 35%;">Nomor Induk Siswa (NIS)</td><td class="fw-bold">: {{ $student->student_number ?: '-' }}</td></tr>
                    <tr><td>Nomor Registrasi PORMIN</td><td>: {{ $student->registration?->registration_number ?: '-' }}</td></tr>
                    <tr><td>Status Murid</td><td>: {{ $student->status }}</td></tr>
                </table>
            </div>
            <div class="col-4 text-end">
                <div class="border border-dark d-inline-block text-center align-middle" style="width: 80px; height: 105px; line-height: 105px;">
                    @if($student->photo)
                        <img src="{{ asset('storage/' . $student->photo) }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <span class="small text-muted">Pas Foto 3x4</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- 1. Biodata Siswa -->
        <div class="fw-bold text-uppercase border-bottom border-dark pb-1 mb-2" style="font-size: 11pt;">I. BIODATA PRIBADI SISWA</div>
        <div class="row mb-3">
            <div class="col-6">
                <table class="table table-sm table-borderless table-porsis mb-0">
                    <tr><td style="width: 45%;">NIK Siswa</td><td>: {{ $student->nik ?: '-' }}</td></tr>
                    <tr><td>NISN</td><td>: {{ $student->nisn ?: '-' }}</td></tr>
                    <tr><td>Nama Lengkap</td><td class="fw-bold">: {{ $student->full_name }}</td></tr>
                    <tr><td>Nama Panggilan</td><td>: {{ $student->nickname ?: '-' }}</td></tr>
                    <tr><td>Tempat, Tgl Lahir</td><td>: {{ $student->birth_place }}, {{ $student->birth_date?->format('d/m/Y') }}</td></tr>
                    <tr><td>Jenis Kelamin</td><td>: {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                    <tr><td>Agama</td><td>: {{ $student->religion }}</td></tr>
                    <tr><td>Kewarganegaraan</td><td>: {{ $student->citizenship }}</td></tr>
                    <tr><td>Anak Ke / Dari</td><td>: {{ $student->child_order }} dari {{ ($student->siblings_count ?: 0) + 1 }} bersaudara</td></tr>
                </table>
            </div>
            <div class="col-6">
                <table class="table table-sm table-borderless table-porsis mb-0">
                    <tr><td style="width: 45%;">No. Kartu Keluarga</td><td>: {{ $student->kk_number ?: '-' }}</td></tr>
                    <tr><td>No. Akta Kelahiran</td><td>: {{ $student->birth_cert_no ?: '-' }}</td></tr>
                    <tr><td>Alamat Rumah</td><td>: {{ $student->address }}</td></tr>
                    <tr><td>RT / RW / Kelurahan</td><td>: {{ $student->rt_rw ?: '-' }} / {{ $student->kelurahan ?: '-' }}</td></tr>
                    <tr><td>Kecamatan / Kode Pos</td><td>: {{ $student->kecamatan ?: '-' }} / {{ $student->postal_code ?: '-' }}</td></tr>
                    <tr><td>Telepon / HP</td><td>: {{ $student->phone }}</td></tr>
                    <tr><td>Asal Sekolah</td><td>: {{ $student->previous_school ?: '-' }}</td></tr>
                    <tr><td>Berat / Tinggi Badan</td><td>: {{ $student->weight ? $student->weight . ' kg' : '-' }} / {{ $student->height ? $student->height . ' cm' : '-' }}</td></tr>
                    <tr><td>Cita-cita</td><td>: {{ $student->aspiration ?: '-' }}</td></tr>
                </table>
            </div>
        </div>

        <!-- 2. Biodata Orang Tua -->
        <div class="fw-bold text-uppercase border-bottom border-dark pb-1 mb-2" style="font-size: 11pt;">II. DATA ORANG TUA / WALI KANDUNG</div>
        <table class="table table-sm table-bordered text-center align-middle mb-4" style="font-size: 10pt; border-color: #000;">
            <thead>
                <tr class="table-light">
                    <th>Keterangan</th>
                    <th>Ayah Kandung</th>
                    <th>Ibu Kandung</th>
                    <th>Wali Murid</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-start">Nama Lengkap</td>
                    <td class="fw-bold">{{ $student->father_name }}</td>
                    <td class="fw-bold">{{ $student->mother_name }}</td>
                    <td>{{ $student->guardian_name ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="text-start">NIK</td>
                    <td>{{ $student->father_nik ?: '-' }}</td>
                    <td>{{ $student->mother_nik ?: '-' }}</td>
                    <td>{{ $student->guardian_nik ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="text-start">Tanggal Lahir</td>
                    <td>{{ $student->father_birth_date?->format('d/m/Y') ?: '-' }}</td>
                    <td>{{ $student->mother_birth_date?->format('d/m/Y') ?: '-' }}</td>
                    <td>{{ $student->guardian_birth_date?->format('d/m/Y') ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="text-start">Pendidikan</td>
                    <td>{{ $student->father_education ?: '-' }}</td>
                    <td>{{ $student->mother_education ?: '-' }}</td>
                    <td>{{ $student->guardian_education ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="text-start">Pekerjaan</td>
                    <td>{{ $student->father_job ?: '-' }}</td>
                    <td>{{ $student->mother_job ?: '-' }}</td>
                    <td>{{ $student->guardian_job ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="text-start">Penghasilan</td>
                    <td>{{ $formatIncome($student->father_income) }}</td>
                    <td>{{ $formatIncome($student->mother_income) }}</td>
                    <td>{{ $formatIncome($student->guardian_income) }}</td>
                </tr>
                <tr>
                    <td class="text-start">Nomor HP / WhatsApp</td>
                    <td>{{ $student->father_phone ?: '-' }}</td>
                    <td>{{ $student->mother_phone ?: '-' }}</td>
                    <td>{{ $student->guardian_phone ?: '-' }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Tanda Tangan -->
        <div class="row text-center mt-5" style="font-size: 10.5pt;">
            <div class="col-6">
                <div>Orang Tua / Wali Murid,</div>
                <div style="height: 60px;"></div>
                <div class="fw-bold text-decoration-underline">( {{ $student->father_name ?: $student->mother_name }} )</div>
            </div>
            <div class="col-6">
                <div>Palembang, {{ now()->translatedFormat('d F Y') }}</div>
                <div>Petugas Administrasi PORSIS,</div>
                <div style="height: 60px;"></div>
                <div class="fw-bold text-decoration-underline">( Panitia PMB Al-Azhar Cairo )</div>
            </div>
        </div>
    </div>
</body>
</html>
