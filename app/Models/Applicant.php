<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Applicant extends Model
{
    protected $fillable = [
        'recruitment_period_id',
        'name',
        'student_id',
        'email',
        'phone',
        'major',
        'blood_type',
        'emergency_contact',
        'health_history',
        'files',
        'status',
        'notes',
    ];

    protected $casts = [
        'files' => 'array',
    ];

    /**
     * Relationships
     */
    public function recruitmentPeriod(): BelongsTo
    {
        return $this->belongsTo(RecruitmentPeriod::class);
    }
}
