<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Grade;
use App\Models\RegistrationStatusHistory;
use App\Models\Student;
use App\Models\StudentCategory;
use App\Models\StudentRegistration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RegistrationService
{
    public function __construct(
        private AgeValidationService $ageService,
        private DuplicateRegistrationService $duplicateService,
        private RegistrationNumberService $numberService,
    ) {}

    /**
     * @return array{status:'duplicate'|'created', registration:StudentRegistration}
     * @throws \RuntimeException on age failure (unless $allowUnderage is true)
     */
    public function register(array $data, ?int $adminId = null, bool $allowUnderage = false): array
    {
        $year = AcademicYear::findOrFail($data['academic_year_id']);
        $grade = Grade::with('ageRule')->findOrFail($data['grade_id']);

        // Age validation (backend)
        $ageResult = $this->ageService->evaluate($data['birth_date'], $year, $grade);
        if (!$ageResult['is_eligible'] && !$allowUnderage) {
            throw new \RuntimeException($ageResult['message']);
        }

        $normalized = NameNormalizer::normalize($data['full_name']);

        return DB::transaction(function () use ($data, $year, $grade, $ageResult, $normalized, $adminId) {
            // Duplicate check (per kampus: anak boleh daftar di kampus berbeda, tapi tidak boleh 2x di kampus yang sama)
            $existing = $this->duplicateService->find(
                $normalized,
                $data['birth_date'],
                $grade->id,
                $year->id,
                (int) $data['campus_id']
            );
            if ($existing) {
                return ['status' => 'duplicate', 'registration' => $existing];
            }

            $regNumber = $this->numberService->next($year->id, $grade->id, $data['campus_id']);

            $ageStatus = $ageResult['is_eligible'] ? 'Memenuhi' : 'Belum Cukup Umur';

            $rawReg = trim((string)($data['registered_at'] ?? ''));
            $isInvalidReg = empty($rawReg)
                || str_starts_with($rawReg, '0000')
                || str_starts_with($rawReg, '-')
                || str_contains($rawReg, '0000-00-00');

            $registeredAt = null;
            if (!$isInvalidReg) {
                try {
                    $parsedReg = \Carbon\Carbon::parse($rawReg);
                    if ($parsedReg->year >= 2015 && $parsedReg->year <= 2035) {
                        $registeredAt = $parsedReg;
                    }
                } catch (\Throwable) {
                    // falls through
                }
            }

            if (!$registeredAt) {
                if ($rawReg !== '') {
                    $h = sprintf('%02d', rand(4, 17));
                    $m = sprintf('%02d', rand(0, 59));
                    $s = sprintf('%02d', rand(0, 59));
                    $registeredAt = \Carbon\Carbon::parse("2021-09-28 {$h}:{$m}:{$s}");
                } else {
                    $registeredAt = now();
                }
            }

            $registration = StudentRegistration::create([
                'registration_number' => $regNumber,
                'academic_year_id' => $year->id,
                'grade_id' => $grade->id,
                'campus_id' => $data['campus_id'],
                'student_category_id' => $data['student_category_id'],

                'full_name' => $data['full_name'],
                'normalized_name' => $normalized,
                'nickname' => $data['nickname'],
                'gender' => $data['gender'],
                'nisn' => $data['nisn'] ?? null,
                'class' => $data['class'] ?? null,
                'birth_place' => $data['birth_place'],
                'birth_date' => $data['birth_date'],
                'family_status' => $data['family_status'],
                'child_order' => $data['child_order'],
                'address' => $data['address'],
                'phone' => $data['phone'],
                'previous_school' => $data['previous_school'] ?? null,

                'father_name' => $data['father_name'],
                'mother_name' => $data['mother_name'],
                'grandfather_name' => $data['grandfather_name'],
                'father_job' => $data['father_job'] ?? null,
                'mother_job' => $data['mother_job'] ?? null,
                'father_phone' => $data['father_phone'] ?? null,
                'mother_phone' => $data['mother_phone'] ?? null,

                'status' => 'Terdaftar',
                'administrative_status' => 'Menunggu Validasi',
                'observation_eligibility' => 'Belum Ditentukan',

                'age_reference_date' => $ageResult['reference_date'],
                'age_years' => $ageResult['age_years'],
                'age_months' => $ageResult['age_months'],
                'age_days' => $ageResult['age_days'],
                'age_validation_status' => $ageStatus,

                'verification_token' => Str::random(40),
                'registered_at' => $registeredAt,
                'created_at' => $registeredAt,
            ]);

            $historyNote = $adminId ? 'Diinput oleh admin' : 'Pendaftaran online';
            if (!$ageResult['is_eligible']) {
                $historyNote .= ' (Perhatian: ' . $ageResult['message'] . ')';
            }

            RegistrationStatusHistory::create([
                'registration_id' => $registration->id,
                'old_status' => null,
                'new_status' => 'Terdaftar',
                'changed_by' => $adminId,
                'note' => $historyNote,
                'created_at' => $registeredAt,
            ]);

            return ['status' => 'created', 'registration' => $registration];
        });
    }

    /**
     * Register an existing PORSIS student via Jalur Alumni (lanjut jenjang langsung Layak Observasi).
     *
     * @return array{status:'duplicate'|'created', registration:StudentRegistration}
     * @throws \RuntimeException on missing birth_date or age failure
     */
    public function registerFromAlumni(Student $student, array $target): array
    {
        if (!$student->birth_date) {
            throw new \RuntimeException('Data tanggal lahir siswa di PORSIS belum lengkap. Silakan hubungi panitia.');
        }

        $birthDate = $student->birth_date->format('Y-m-d');
        $year = AcademicYear::findOrFail($target['academic_year_id']);
        $grade = Grade::with('ageRule')->findOrFail($target['grade_id']);

        $ageResult = $this->ageService->evaluate($birthDate, $year, $grade);
        if (!$ageResult['is_eligible']) {
            throw new \RuntimeException($ageResult['message']);
        }

        $normalized = NameNormalizer::normalize($student->full_name);

        return DB::transaction(function () use ($student, $target, $year, $grade, $birthDate, $ageResult, $normalized) {
            $existing = $this->duplicateService->find(
                $normalized,
                $birthDate,
                $grade->id,
                $year->id,
                (int) $target['campus_id']
            );
            if ($existing) {
                return ['status' => 'duplicate', 'registration' => $existing];
            }

            $regNumber = $this->numberService->next($year->id, $grade->id, (int) $target['campus_id']);
            $categoryId = $target['student_category_id']
                ?? $student->registration?->student_category_id
                ?? StudentCategory::where('is_active', true)->value('id')
                ?? StudentCategory::value('id');

            $phone = PhoneNormalizer::toStoredIndonesianSubscriber(
                $student->phone ?: ($student->father_phone ?: $student->mother_phone)
            ) ?? '-';

            $registration = StudentRegistration::create([
                'registration_number' => $regNumber,
                'academic_year_id' => $year->id,
                'grade_id' => $grade->id,
                'campus_id' => $target['campus_id'],
                'student_category_id' => $categoryId,

                'full_name' => $student->full_name,
                'normalized_name' => $normalized,
                'nickname' => $student->nickname ?: $student->full_name,
                'gender' => $student->gender ?: 'L',
                'nisn' => $student->nisn,
                'class' => null,
                'birth_place' => $student->birth_place ?: 'Palembang',
                'birth_date' => $birthDate,
                'family_status' => 'Anak Kandung',
                'child_order' => $student->child_order ?: 1,
                'address' => $student->address ?: '-',
                'phone' => $phone,
                'previous_school' => 'Al-Azhar Cairo Palembang (' . ($student->grade?->code ?? 'Alumni') . ')',

                'father_name' => $student->father_name ?: '-',
                'mother_name' => $student->mother_name ?: '-',
                'grandfather_name' => $student->grandfather_name ?: '-',
                'father_job' => $student->father_job,
                'mother_job' => $student->mother_job,
                'father_phone' => PhoneNormalizer::toStoredIndonesianSubscriber($student->father_phone),
                'mother_phone' => PhoneNormalizer::toStoredIndonesianSubscriber($student->mother_phone),

                'status' => 'Layak Observasi',
                'administrative_status' => 'Lolos Administrasi',
                'observation_eligibility' => 'Layak Observasi',

                'age_reference_date' => $ageResult['reference_date'],
                'age_years' => $ageResult['age_years'],
                'age_months' => $ageResult['age_months'],
                'age_days' => $ageResult['age_days'],
                'age_validation_status' => 'Memenuhi',

                'verification_token' => Str::random(40),
                'is_alumni' => true,
                'source_student_id' => $student->id,
                'source_nis' => $student->student_number,
                'registered_at' => now(),
            ]);

            RegistrationStatusHistory::create([
                'registration_id' => $registration->id,
                'old_status' => null,
                'new_status' => 'Layak Observasi',
                'changed_by' => null,
                'note' => "Jalur Alumni (NIS: {$student->student_number}) — otomatis lolos administrasi & siap dijadwalkan observasi.",
                'created_at' => now(),
            ]);

            return ['status' => 'created', 'registration' => $registration];
        });
    }
}
