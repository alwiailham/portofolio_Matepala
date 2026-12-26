<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Equipment extends Model
{
    protected $fillable = [
        'equipment_category_id',
        'name',
        'code',
        'brand',
        'quantity',
        'condition',
        'is_lendable',
        'purchase_date',
    ];

    protected $casts = [
        'is_lendable' => 'boolean',
        'purchase_date' => 'date',
        'quantity' => 'integer',
    ];

    /**
     * Relationships
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(EquipmentCategory::class, 'equipment_category_id');
    }
}
