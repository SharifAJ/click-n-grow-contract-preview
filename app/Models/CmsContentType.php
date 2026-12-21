<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CmsContentType extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'singular_label',
        'plural_label',
        'fields',
        'is_public',
        'has_archive',
    ];

    protected function casts(): array
    {
        return [
            'fields' => 'array',
            'is_public' => 'boolean',
            'has_archive' => 'boolean',
        ];
    }

    public function entries(): HasMany
    {
        return $this->hasMany(CmsContentEntry::class);
    }
}
