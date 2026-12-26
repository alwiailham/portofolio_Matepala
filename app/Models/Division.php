<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Division extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'vision',
        'mission',
        'cover_image',
        'is_active',
    ];

    /**
     * Relationships
     */
    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    /**
     * Helper Methods
     */
    public function getActiveMembers()
    {
        $activePeriod = Period::where('is_active', true)->first();
        
        if (!$activePeriod) return collect();

        return $this->members()
            ->where('period_id', $activePeriod->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }
}
