<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ThemeCategory extends Model
{
    protected $guarded = [];

    /**
     * Themes in this category
     */
    public function themes(): HasMany
    {
        return $this->hasMany(Theme::class, 'category_id')->orderBy('sort_order');
    }

    /**
     * Active themes in this category
     */
    public function activeThemes(): HasMany
    {
        return $this->themes()->where('is_active', true);
    }
}
