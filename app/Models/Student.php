<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $student_registration_id
 * @property int $academic_year_id
 * @property int $grade_id
 * @property int $campus_id
 * @property string|null $student_number
 * @property string $status
 * @property string $data_completion_status
 * @property string|null $photo
 * @property string|null $nik
 * @property string|null $nisn
 * @property string $full_name
 * @property string|null $nickname
 * @property string $birth_place
 * @property Carbon|null $birth_date
 * @property string $gender
 * @property string $religion
 * @property string|null $email
 * @property string $address
 * @property int $child_order
 * @property string|null $kk_number
 * @property int $siblings_count
 * @property string|null $grandfather_name
 * @property string|null $transport_mode
 * @property string|null $aspiration
 * @property string $citizenship
 * @property string|null $rt_rw
 * @property string|null $kelurahan
 * @property string|null $kecamatan
 * @property string|null $postal_code
 * @property string|null $phone
 * @property string|null $birth_cert_no
 * @property string|null $previous_school
 * @property string|null $ijazah_no
 * @property string|null $kks_no
 * @property int|null $weight
 * @property int|null $height
 * @property int|null $distance_to_school
 * @property string $residence_type
 * @property string|null $father_nik
 * @property string $father_name
 * @property Carbon|null $father_birth_date
 * @property string|null $father_phone
 * @property string|null $father_income
 * @property string|null $father_job
 * @property string|null $father_education
 * @property string|null $mother_nik
 * @property string $mother_name
 * @property Carbon|null $mother_birth_date
 * @property string|null $mother_phone
 * @property string|null $mother_income
 * @property string|null $mother_job
 * @property string|null $mother_education
 * @property string|null $guardian_relation
 * @property string|null $guardian_nik
 * @property string|null $guardian_name
 * @property Carbon|null $guardian_birth_date
 * @property string|null $guardian_phone
 * @property string|null $guardian_income
 * @property string|null $guardian_job
 * @property string|null $guardian_education
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Student extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'birth_date' => 'date',
        'father_birth_date' => 'date',
        'mother_birth_date' => 'date',
        'guardian_birth_date' => 'date',
    ];

    public function registration()
    {
        return $this->belongsTo(StudentRegistration::class, 'student_registration_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    /**
     * Sinkronisasi data awal dari pendaftaran PORMIN yang dinyatakan Diterima ke PORSIS
     */
    public static function syncFromRegistration(StudentRegistration $registration): self
    {
        $student = static::firstOrNew(['student_registration_id' => $registration->id]);

        $student->academic_year_id = $registration->academic_year_id;
        $student->grade_id = $registration->grade_id;
        $student->campus_id = $registration->campus_id;
        $student->full_name = $registration->full_name;
        $student->nickname = $registration->nickname;
        $student->gender = $registration->gender;
        $student->nisn = $registration->nisn;
        $student->birth_place = $registration->birth_place;
        $student->birth_date = $registration->birth_date;
        $student->address = $registration->address;
        $student->phone = $registration->phone;
        $student->previous_school = $registration->previous_school;
        $student->child_order = $registration->child_order ?: 1;

        $student->father_name = $registration->father_name;
        $student->mother_name = $registration->mother_name;
        $student->grandfather_name = $registration->grandfather_name;
        $student->father_job = $registration->father_job;
        $student->mother_job = $registration->mother_job;
        $student->father_phone = $registration->father_phone;
        $student->mother_phone = $registration->mother_phone;

        if (!$student->status) {
            $student->status = 'Aktif';
        }

        // Generate NIS jika belum ada (mengikuti format NIS khusus per Grade)
        if (!$student->student_number) {
            $student->student_number = \App\Services\StudentNumberService::generate(
                (int) $registration->academic_year_id,
                (int) $registration->grade_id,
                (int) $registration->campus_id
            );
        }

        $student->checkCompletionStatus();
        $student->save();

        return $student;
    }

    /**
     * Hitung & simpan status kelengkapan data murid
     */
    public function checkCompletionStatus(): string
    {
        $requiredFields = [
            // Pas Foto Calon Murid (Wajib)
            $this->photo,

            // Calon Murid
            $this->nik,
            $this->kk_number,
            $this->birth_cert_no,
            $this->religion,
            $this->citizenship,

            // Biodata Ayah (Wajib Semua 7 field)
            $this->father_nik,
            $this->father_name,
            $this->father_birth_date,
            $this->father_phone,
            $this->father_education,
            $this->father_job,
            $this->father_income,

            // Biodata Ibu (Wajib Semua 7 field)
            $this->mother_nik,
            $this->mother_name,
            $this->mother_birth_date,
            $this->mother_phone,
            $this->mother_education,
            $this->mother_job,
            $this->mother_income,
        ];

        $isComplete = true;
        foreach ($requiredFields as $field) {
            if (empty($field)) {
                $isComplete = false;
                break;
            }
        }

        $this->data_completion_status = $isComplete ? 'Lengkap' : 'Belum Lengkap';
        return $this->data_completion_status;
    }

    /**
     * Hitung persentase pengisian data PORSIS secara adil & proporsional
     */
    public function getCompletionPercentageAttribute(): int
    {
        $requiredFields = [
            'photo',
            'nik', 'full_name', 'birth_place', 'birth_date', 'gender',
            'religion', 'citizenship', 'phone', 'address', 'kk_number', 'birth_cert_no',
            'father_nik', 'father_name', 'father_birth_date', 'father_phone', 'father_education', 'father_job', 'father_income',
            'mother_nik', 'mother_name', 'mother_birth_date', 'mother_phone', 'mother_education', 'mother_job', 'mother_income',
        ];

        $optionalFields = [
            'nickname', 'nisn', 'email', 'child_order', 'siblings_count',
            'grandfather_name', 'aspiration', 'rt_rw', 'kelurahan', 'kecamatan', 'postal_code',
            'weight', 'height', 'distance_to_school', 'transport_mode', 'residence_type',
            'previous_school', 'ijazah_no',
        ];

        $reqFilled = 0;
        foreach ($requiredFields as $field) {
            if (!empty($this->{$field})) {
                $reqFilled++;
            }
        }

        $optFilled = 0;
        foreach ($optionalFields as $field) {
            if (!empty($this->{$field})) {
                $optFilled++;
            }
        }

        $reqScore = ($reqFilled / count($requiredFields)) * 80;
        $optScore = min(20, ($optFilled / 10) * 20);

        $total = (int) round($reqScore + $optScore);

        if ($reqFilled === count($requiredFields)) {
            return max(95, min(100, $total));
        }

        return min(90, max(15, $total));
    }
}
