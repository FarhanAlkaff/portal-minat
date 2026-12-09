<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $registration_number
 * @property int $academic_year_id
 * @property int $grade_id
 * @property int $campus_id
 * @property int $student_category_id
 * @property string $full_name
 * @property string $normalized_name
 * @property string|null $nickname
 * @property string $gender
 * @property string|null $nisn
 * @property string|null $class
 * @property string $birth_place
 * @property Carbon|null $birth_date
 * @property string $family_status
 * @property int $child_order
 * @property string $address
 * @property string $phone
 * @property string|null $previous_school
 * @property string $father_name
 * @property string $mother_name
 * @property string $grandfather_name
 * @property string|null $father_job
 * @property string|null $mother_job
 * @property string|null $father_phone
 * @property string|null $mother_phone
 * @property string $status
 * @property string $payment_status
 * @property int $payment_amount
 * @property string|null $payment_method
 * @property Carbon|null $paid_at
 * @property int|null $paid_by
 * @property string|null $payment_note
 * @property string $rereg_payment_status
 * @property int|null $rereg_payment_amount
 * @property string|null $rereg_payment_method
 * @property string|null $rereg_bank_name
 * @property string|null $rereg_account_number
 * @property Carbon|null $rereg_paid_at
 * @property int|null $rereg_paid_by
 * @property string|null $rereg_payment_note
 * @property string $administrative_status
 * @property string $observation_eligibility
 * @property Carbon|null $age_reference_date
 * @property int $age_years
 * @property int $age_months
 * @property int $age_days
 * @property string $age_validation_status
 * @property Carbon|null $observation_date
 * @property string|null $observation_time
 * @property string|null $observation_location
 * @property string|null $observation_room
 * @property string|null $observation_notes
 * @property string|null $observation_result
 * @property string|null $observation_result_file
 * @property Carbon|null $observation_result_uploaded_at
 * @property int|null $observation_result_uploaded_by
 * @property string $verification_token
 * @property bool $is_alumni
 * @property int|null $source_student_id
 * @property string|null $source_nis
 * @property Carbon|null $registered_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class StudentRegistration extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'birth_date' => 'date',
        'age_reference_date' => 'date',
        'observation_date' => 'date',
        'registered_at' => 'datetime',
        'paid_at' => 'datetime',
        'payment_amount' => 'integer',
        'rereg_paid_at' => 'datetime',
        'rereg_payment_amount' => 'integer',
        'observation_result_uploaded_at' => 'datetime',
        'is_alumni' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(function (self $reg) {
            if ($reg->status === 'Diterima') {
                Student::syncFromRegistration($reg);
            }
        });
    }

    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function grade() { return $this->belongsTo(Grade::class); }
    public function campus() { return $this->belongsTo(Campus::class); }
    public function category() { return $this->belongsTo(StudentCategory::class, 'student_category_id'); }
    public function student() { return $this->hasOne(Student::class, 'student_registration_id'); }
    public function notes() { return $this->hasMany(RegistrationNote::class, 'registration_id')->latest(); }
    public function histories() { return $this->hasMany(RegistrationStatusHistory::class, 'registration_id')->latest('id'); }
    public function paidByUser() { return $this->belongsTo(User::class, 'paid_by'); }
    public function reregPaidByUser() { return $this->belongsTo(User::class, 'rereg_paid_by'); }
    public function sourceStudent() { return $this->belongsTo(Student::class, 'source_student_id'); }
}
