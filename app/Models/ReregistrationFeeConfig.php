<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReregistrationFeeConfig extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'amount' => 'integer',
        'is_active' => 'boolean',
    ];

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    /**
     * Resolve the most specific active reregistration fee config for a given grade & campus:
     * 1) exact grade + campus
     * 2) grade only (campus = null)
     * 3) campus only (grade = null)
     * 4) global default (grade = null, campus = null)
     */
    public static function resolveFor(?int $gradeId, ?int $campusId): ?self
    {
        $configs = self::query()
            ->where('is_active', true)
            ->where(function ($q) use ($gradeId) {
                $q->where('grade_id', $gradeId)->orWhereNull('grade_id');
            })
            ->where(function ($q) use ($campusId) {
                $q->where('campus_id', $campusId)->orWhereNull('campus_id');
            })
            ->get();

        if ($configs->isEmpty()) {
            return null;
        }

        return $configs->sortByDesc(function (self $c) use ($gradeId, $campusId) {
            $score = 0;
            if ($c->grade_id !== null && $c->grade_id === $gradeId) {
                $score += 2;
            }
            if ($c->campus_id !== null && $c->campus_id === $campusId) {
                $score += 1;
            }
            return $score;
        })->first();
    }
}
