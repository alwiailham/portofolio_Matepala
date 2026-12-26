<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Member extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'period_id',
        'division_id',
        'name',
        'position',
        'position_level',
        'photo',
        'student_id',
        'bio',
        'sort_order',
        'is_active',
    ];

    /**
     * Relationships
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByPeriod($query, $periodId)
    {
        return $query->where('period_id', $periodId);
    }

    public function scopeInti($query)
    {
        return $query->where('position_level', 'inti');
    }

    public function scopeDivisi($query)
    {
        return $query->where('position_level', 'divisi');
    }

    /**
     * Accessors
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if ($this->photo) {
            return Storage::url($this->photo);
        }
        return 'https://i.pravatar.cc/300';
    }
}
