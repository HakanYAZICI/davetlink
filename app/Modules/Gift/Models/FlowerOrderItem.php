<?php

namespace App\Modules\Gift\Models;

use Illuminate\Database\Eloquent\Model;

class FlowerOrderItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'price_per_item' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(FlowerOrder::class, 'flower_order_id');
    }

    public function product()
    {
        return $this->belongsTo(FlowerProduct::class, 'flower_product_id');
    }
}
