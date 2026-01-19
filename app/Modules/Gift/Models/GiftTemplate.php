<?php

namespace App\Modules\Gift\Models;

use Illuminate\Database\Eloquent\Model;

class GiftTemplate extends Model
{
    protected $guarded = [];

    protected $casts = [
        'suggested_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
