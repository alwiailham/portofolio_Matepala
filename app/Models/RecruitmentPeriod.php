<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecruitmentPeriod extends Model
{
    protected $fillable = [
        'name',
        'year',
        'start_date',
        'end_date',
        'quota',
        'is_open',
        'description',
        'banner_image',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_open' => 'boolean',
    ];

    /**
     * Relationships
     */
    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class);
    }
}
