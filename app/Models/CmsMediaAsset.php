<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CmsMediaAsset extends Model
{
    protected $fillable = [
        'title',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'alt_text',
    ];

    protected function casts(): array
    {
        return ['file_size' => 'integer'];
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }
}
