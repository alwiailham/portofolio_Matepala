<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class OrganizationProfile extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
    ];

    /**
     * Accessor for value based on type
     */
    public function getFormattedValueAttribute()
    {
        if ($this->type === 'json') {
            return json_decode($this->value, true);
        }

        if ($this->type === 'image' && $this->value) {
            return Storage::url($this->value);
        }

        return $this->value;
    }
}
