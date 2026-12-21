<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Crop extends Model
{
    protected $fillable = [
        'icon',
        'name',
        'description',
        'details',
        'sowing_months',
        'pdf_en',
        'pdf_hi',
        'images',
        'is_active',
        'display_order',
    ];

    protected $casts = [
        'sowing_months' => 'array',
        'images' => 'array',
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_order')->orderBy('id');
    }
}
