<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CmsContentEntry extends Model
{
    protected $fillable = [
        'cms_content_type_id',
        'title',
        'slug',
        'data',
        'is_published',
        'published_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    public function contentType(): BelongsTo
    {
        return $this->belongsTo(CmsContentType::class, 'cms_content_type_id');
    }
}
