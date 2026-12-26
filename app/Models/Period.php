<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Period extends Model
{
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Relationships
     */
    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

    /**
     * Static Helper
     */
    public static function getActive()
    {
        return self::where('is_active', true)->first();
    }
}
