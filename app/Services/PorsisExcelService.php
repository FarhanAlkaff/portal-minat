<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Grade;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PorsisExcelService
{
    public const HEADERS = [
        'nis',
        'tahun_ajaran',
        'kode_grade',
        'kampus',
        'nama_lengkap',
        'nama_panggilan',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'nik',
        'kk',
        'nisn',
        'no_akta',
        'no_hp',
        'email',
        'alamat',
        'asal_sekolah',
        'nama_ayah',
        'nik_ayah',
        'hp_ayah',
        'pekerjaan_ayah',
        'pendidikan_ayah',
        'penghasilan_ayah',
        'nama_ibu',
        'nik_ibu',
        'hp_ibu',
        'pekerjaan_ibu',
        'pendidikan_ibu',
        'penghasilan_ibu',
    ];

    public function buildTemplateSpreadsheet(): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Import PORSIS');

        $sheet->fromArray(self::HEADERS, null, 'A1');
        $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count(self::HEADERS));

        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '6B2D8C'],
            ],
        ]);

        $activeYear = AcademicYear::active()?->name ?? '2026/2027';
        $sample = [
            '', // nis kosong -> otomatis digenerate sesuai format NIS Grade
            $activeYear,
            'SD',
            'Sudirman',
            'Ahmad Zaki Contoh',
            'Zaki',
            'L',
            'Palembang',
            '2018-05-14',
            'Islam',
            '1671011405180001',
            '1671010101100001',
            '0181234567',
            '1671-LU-14052018-0001',
            '081234567890',
            'ortu@example.com',
            'Jl. Jenderal Sudirman KM 3, Palembang',
            'TK Al-Azhar Cairo Palembang',
            'Budi Santoso',
            '1671010101800001',
            '081234567891',
            'Wiraswasta',
            'S1',
            '10000000',
            'Siti Aminah',
            '1671010101850002',
            '081234567892',
            'Ibu Rumah Tangga',
            'S1',
            '0',
        ];

        foreach ($sample as $idx => $val) {
            $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($idx + 1);
            $sheet->setCellValueExplicit("{$col}2", (string) $val, DataType::TYPE_STRING);
        }

        foreach (range(1, count(self::HEADERS)) as $colIdx) {
            $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx);
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return $spreadsheet;
    }

    public function buildExportSpreadsheet(Collection $students): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Siswa PORSIS');

        $headers = [
            'No', 'NIS', 'Tahun Ajaran', 'Grade', 'Kampus', 'Status Murid', 'Kelengkapan',
            'Nama Lengkap', 'Nama Panggilan', 'L/P', 'Tempat Lahir', 'Tanggal Lahir', 'Agama',
            'NIK', 'KK', 'NISN', 'No. Akta', 'No. HP', 'Email', 'Alamat', 'Asal Sekolah',
            'Nama Ayah', 'HP Ayah', 'Pekerjaan Ayah', 'Nama Ibu', 'HP Ibu', 'Pekerjaan Ibu',
        ];
        $sheet->fromArray($headers, null, 'A1');
        $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headers));

        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '6B2D8C'],
            ],
        ]);

        $rowNum = 2;
        foreach ($students as $i => $s) {
            $sheet->setCellValue("A{$rowNum}", $i + 1);
            $sheet->setCellValueExplicit("B{$rowNum}", (string) ($s->student_number ?? ''), DataType::TYPE_STRING);
            $sheet->setCellValue("C{$rowNum}", $s->academicYear?->name ?? '');
            $sheet->setCellValue("D{$rowNum}", $s->grade?->code ?? '');
            $sheet->setCellValue("E{$rowNum}", $s->campus?->name ?? '');
            $sheet->setCellValue("F{$rowNum}", $s->status ?? '');
            $sheet->setCellValue("G{$rowNum}", "{$s->data_completion_status} ({$s->completion_percentage}%)");
            $sheet->setCellValue("H{$rowNum}", $s->full_name);
            $sheet->setCellValue("I{$rowNum}", $s->nickname ?? '');
            $sheet->setCellValue("J{$rowNum}", $s->gender);
            $sheet->setCellValue("K{$rowNum}", $s->birth_place ?? '');
            $sheet->setCellValue("L{$rowNum}", $s->birth_date?->format('Y-m-d') ?? '');
            $sheet->setCellValue("M{$rowNum}", $s->religion ?? '');
            $sheet->setCellValueExplicit("N{$rowNum}", (string) ($s->nik ?? ''), DataType::TYPE_STRING);
            $sheet->setCellValueExplicit("O{$rowNum}", (string) ($s->kk_number ?? ''), DataType::TYPE_STRING);
            $sheet->setCellValueExplicit("P{$rowNum}", (string) ($s->nisn ?? ''), DataType::TYPE_STRING);
            $sheet->setCellValueExplicit("Q{$rowNum}", (string) ($s->birth_cert_no ?? ''), DataType::TYPE_STRING);
            $sheet->setCellValueExplicit("R{$rowNum}", (string) ($s->phone ?? ''), DataType::TYPE_STRING);
            $sheet->setCellValue("S{$rowNum}", $s->email ?? '');
            $sheet->setCellValue("T{$rowNum}", $s->address ?? '');
            $sheet->setCellValue("U{$rowNum}", $s->previous_school ?? '');
            $sheet->setCellValue("V{$rowNum}", $s->father_name ?? '');
            $sheet->setCellValueExplicit("W{$rowNum}", (string) ($s->father_phone ?? ''), DataType::TYPE_STRING);
            $sheet->setCellValue("X{$rowNum}", $s->father_job ?? '');
            $sheet->setCellValue("Y{$rowNum}", $s->mother_name ?? '');
            $sheet->setCellValueExplicit("Z{$rowNum}", (string) ($s->mother_phone ?? ''), DataType::TYPE_STRING);
            $sheet->setCellValue("AA{$rowNum}", $s->mother_job ?? '');
            $rowNum++;
        }

        foreach (range(1, count($headers)) as $colIdx) {
            $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx);
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return $spreadsheet;
    }

    /**
     * @return array{created:int, updated:int, skipped:int, errors:array<int, string>}
     */
    public function import(UploadedFile $file, ?array $allowedGradeIds = null): array
    {
        $spreadsheet = IOFactory::load($file->getRealPath());
        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);

        if (count($rows) < 2) {
            return ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => ['File Excel kosong atau tidak memiliki baris data.']];
        }

        $rawHeaders = array_map(fn ($h) => strtolower(trim((string) $h)), $rows[0]);
        $years = AcademicYear::all()->keyBy(fn ($y) => strtolower(trim($y->name)));
        $grades = Grade::all()->keyBy(fn ($g) => strtoupper(trim($g->code)));
        $campuses = Campus::all();

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $errors = [];

        foreach (array_slice($rows, 1) as $offset => $rowValues) {
            $lineNo = $offset + 2;
            $nonEmpty = array_filter($rowValues, fn ($v) => trim((string) $v) !== '');
            if (empty($nonEmpty)) {
                continue;
            }

            $data = [];
            foreach ($rawHeaders as $colIdx => $key) {
                if ($key !== '') {
                    $data[$key] = isset($rowValues[$colIdx]) ? trim((string) $rowValues[$colIdx]) : '';
                }
            }

            $yearKey = strtolower($data['tahun_ajaran'] ?? '');
            $gradeKey = strtoupper($data['kode_grade'] ?? '');
            $campusRaw = $data['kampus'] ?? '';

            $year = $years->get($yearKey);
            $grade = $grades->get($gradeKey);
            $campus = $campuses->first(function ($c) use ($campusRaw) {
                return (string) $c->id === $campusRaw
                    || strcasecmp($c->name, $campusRaw) === 0
                    || stripos($c->name, $campusRaw) !== false;
            });

            if (!$year || !$grade || !$campus) {
                $errors[] = "Baris {$lineNo}: Tahun ajaran ('{$data['tahun_ajaran']}'), kode grade ('{$data['kode_grade']}'), atau kampus ('{$campusRaw}') tidak ditemukan.";
                $skipped++;
                continue;
            }

            if ($allowedGradeIds !== null && !in_array($grade->id, $allowedGradeIds)) {
                $errors[] = "Baris {$lineNo}: Anda tidak memiliki hak akses untuk grade {$grade->code}.";
                $skipped++;
                continue;
            }

            $fullName = $data['nama_lengkap'] ?? '';
            $gender = strtoupper(substr($data['jenis_kelamin'] ?? 'L', 0, 1));
            $birthPlace = $data['tempat_lahir'] ?? '';
            $birthDate = $this->parseDate($data['tanggal_lahir'] ?? '');
            $address = $data['alamat'] ?? '';
            $fatherName = $data['nama_ayah'] ?? '';
            $motherName = $data['nama_ibu'] ?? '';

            if (!$fullName || !in_array($gender, ['L', 'P']) || !$birthPlace || !$birthDate || !$address || !$fatherName || !$motherName) {
                $errors[] = "Baris {$lineNo}: Kolom wajib (nama_lengkap, jenis_kelamin L/P, tempat_lahir, tanggal_lahir, alamat, nama_ayah, nama_ibu) belum lengkap atau format tanggal tidak valid.";
                $skipped++;
                continue;
            }

            DB::transaction(function () use ($data, $year, $grade, $campus, $fullName, $gender, $birthPlace, $birthDate, $address, $fatherName, $motherName, &$created, &$updated) {
                $nis = $data['nis'] ?? '';
                $student = $nis !== '' ? Student::where('student_number', $nis)->first() : null;
                $isNew = !$student;

                if (!$student) {
                    $student = new Student();
                    $student->student_number = $nis !== '' ? $nis : StudentNumberService::generate($year->id, $grade->id, $campus->id);
                    $student->status = 'Aktif';
                }

                $student->fill([
                    'academic_year_id' => $year->id,
                    'grade_id' => $grade->id,
                    'campus_id' => $campus->id,
                    'full_name' => $fullName,
                    'nickname' => $data['nama_panggilan'] ?: null,
                    'gender' => $gender,
                    'birth_place' => $birthPlace,
                    'birth_date' => $birthDate,
                    'religion' => $data['agama'] ?: 'Islam',
                    'nik' => $data['nik'] ?: null,
                    'kk_number' => $data['kk'] ?: null,
                    'nisn' => $data['nisn'] ?: null,
                    'birth_cert_no' => $data['no_akta'] ?: null,
                    'phone' => $data['no_hp'] ?: null,
                    'email' => $data['email'] ?: null,
                    'address' => $address,
                    'previous_school' => $data['asal_sekolah'] ?: null,
                    'father_name' => $fatherName,
                    'father_nik' => $data['nik_ayah'] ?: null,
                    'father_phone' => $data['hp_ayah'] ?: null,
                    'father_job' => $data['pekerjaan_ayah'] ?: null,
                    'father_education' => $data['pendidikan_ayah'] ?: null,
                    'father_income' => $data['penghasilan_ayah'] ?: null,
                    'mother_name' => $motherName,
                    'mother_nik' => $data['nik_ibu'] ?: null,
                    'mother_phone' => $data['hp_ibu'] ?: null,
                    'mother_job' => $data['pekerjaan_ibu'] ?: null,
                    'mother_education' => $data['pendidikan_ibu'] ?: null,
                    'mother_income' => $data['penghasilan_ibu'] ?: null,
                ]);

                $student->checkCompletionStatus();
                $student->save();

                if ($isNew) {
                    $created++;
                } else {
                    $updated++;
                }
            });
        }

        return compact('created', 'updated', 'skipped', 'errors');
    }

    private function parseDate($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_numeric($value)) {
            try {
                return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $value))->format('Y-m-d');
            } catch (\Throwable $e) {
                return null;
            }
        }
        try {
            return Carbon::parse((string) $value)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }
}
