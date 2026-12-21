<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CmsMenu extends Model
{
    protected $fillable = ['name', 'location'];

    public function items(): HasMany
    {
        return $this->hasMany(CmsMenuItem::class)->orderBy('sort_order')->orderBy('id');
    }

    public function allItems(): HasMany
    {
        return $this->hasMany(CmsMenuItem::class);
    }

    public function rootItems(): HasMany
    {
        return $this->items()->whereNull('parent_id')->where('is_visible', true);
    }
}
