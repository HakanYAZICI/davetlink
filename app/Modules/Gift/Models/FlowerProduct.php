<?php

namespace App\Modules\Gift\Models;

use Illuminate\Database\Eloquent\Model;

class FlowerProduct extends Model
{
    protected $guarded = [];

    protected $casts = [
        'price' => 'decimal:2',
        'reference_price' => 'decimal:2',
        'is_active' => 'boolean',
        'images' => 'array',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy ('sort_order');
    }

    public function getDiscountPercentage()
    {
        if (!$this->reference_price || $this->reference_price <= $this->price) {
            return 0;
        }
        return round((($this->reference_price - $this->price) / $this->reference_price) * 100);
    }

    public function hasDiscount()
    {
        return $this->reference_price && $this->reference_price > $this->price;
    }

    public function getMainImage()
    {
        if ($this->images && is_array($this->images) && count($this->images) > 0) {
            return $this->images[0];
        }
        return $this->image_url ?? null;
    }
}
