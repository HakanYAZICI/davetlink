<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'name_en',
        'description',
        'icon',
        'type',
        'price',
        'original_price',
        'dealer_commission_rate',
        'features',
        'is_active',
        'is_popular',
        'is_refundable',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'dealer_commission_rate' => 'decimal:2',
        'features' => 'array',
        'is_active' => 'boolean',
        'is_popular' => 'boolean',
        'is_refundable' => 'boolean',
    ];

    /**
     * Get commission amount for dealers
     */
    public function getCommissionAmountAttribute(): float
    {
        return round($this->price * ($this->dealer_commission_rate / 100), 2);
    }

    /**
     * Scope for active products
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for packages only
     */
    public function scopePackages($query)
    {
        return $query->where('type', 'package');
    }

    /**
     * Scope for addons only
     */
    public function scopeAddons($query)
    {
        return $query->where('type', 'addon');
    }

    /**
     * Scope for domain products
     */
    public function scopeDomains($query)
    {
        return $query->where('type', 'domain');
    }

    /**
     * Order by sort order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
