<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Activity extends Model
{
    use SoftDeletes, HasSlug;

    protected $fillable = [
        'division_id',
        'user_id',
        'title',
        'slug',
        'description',
        'content',
        'thumbnail',
        'location',
        'activity_date',
        'activity_date_end',
        'participant_count',
        'status',
        'is_featured',
    ];

    protected $casts = [
        'activity_date' => 'date',
        'activity_date_end' => 'date',
        'is_featured' => 'boolean',
    ];

    /**
     * Slug Configuration
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    /**
     * Relationships
     */
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    /**
     * Scopes
     */
    public function scopeUpcoming($query)
    {
        return $query->where('status', 'upcoming');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByDivision($query, $divisionId)
    {
        return $query->where('division_id', $divisionId);
    }

    /**
     * Accessors
     */
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return Storage::url($this->thumbnail);
        }
        return 'https://picsum.photos/800/600';
    }

    public function getDateRangeLabelAttribute(): string
    {
        if ($this->activity_date_end && $this->activity_date_end->ne($this->activity_date)) {
            return $this->activity_date->format('d M') . ' - ' . $this->activity_date_end->format('d M Y');
        }
        return $this->activity_date->format('d M Y');
    }
}
