<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class EquipmentCategory extends Model
{
    use HasSlug;

    protected $fillable = [
        'name',
        'slug',
    ];

    /**
     * Slug Configuration
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    /**
     * Relationships
     */
    public function equipments(): HasMany
    {
        return $this->hasMany(Equipment::class);
    }
}
