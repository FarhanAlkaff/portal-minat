<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Grade;
use App\Models\Student;

class StudentNumberService
{
    public const DEFAULT_FORMAT = 'PS{YY}-{CAMPUS}-{SEQ}';

    /**
     * Hasilkan Nomor Induk Siswa (NIS) unik berdasarkan format khusus per Grade.
     *
     * Placeholder yang didukung:
     * - {YY}     : 2 digit tahun ajaran mulai (mis. 27)
     * - {YYYY}   : 4 digit tahun ajaran mulai (mis. 2027)
     * - {GRADE}  : Kode jenjang (mis. TK, SD, SMP)
     * - {CAMPUS} : ID kampus (mis. 1, 2)
     * - {SEQ}    : Nomor urut 4 digit per grade & tahun ajaran
     * - {SEQ3}   : Nomor urut 3 digit per grade & tahun ajaran
     */
    public static function generate(int $academicYearId, int $gradeId, int $campusId): string
    {
        $year = AcademicYear::find($academicYearId);
        $grade = Grade::find($gradeId);

        $startYear = (string) ($year?->start_year ?? date('Y'));
        $yy = substr($startYear, -2);
        $gradeCode = strtoupper(trim((string) ($grade?->code ?? 'G')));
        $format = trim((string) ($grade?->nis_format ?: self::DEFAULT_FORMAT));

        $baseCount = Student::where('grade_id', $gradeId)
            ->where('academic_year_id', $academicYearId)
            ->count();

        $seq = $baseCount + 1;

        while (true) {
            $nis = str_replace(
                ['{YYYY}', '{YY}', '{GRADE}', '{CAMPUS}', '{SEQ}', '{SEQ3}'],
                [
                    $startYear,
                    $yy,
                    $gradeCode,
                    (string) $campusId,
                    str_pad((string) $seq, 4, '0', STR_PAD_LEFT),
                    str_pad((string) $seq, 3, '0', STR_PAD_LEFT),
                ],
                $format
            );

            if (!Student::where('student_number', $nis)->exists()) {
                return $nis;
            }

            $seq++;
        }
    }
}
