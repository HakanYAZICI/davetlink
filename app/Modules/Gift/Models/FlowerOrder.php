<?php

namespace App\Modules\Gift\Models;

use Illuminate\Database\Eloquent\Model;

class FlowerOrder extends Model
{
    protected $guarded = [];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'delivery_date' => 'date',
        'payment_response' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($order) {
            if (!$order->order_number) {
                $order->order_number = 'FO-' . strtoupper(uniqid());
            }
        });
    }

    public function event()
    {
        return $this->belongsTo(\App\Modules\Event\Models\Event::class);
    }

    public function items()
    {
        return $this->hasMany(FlowerOrderItem::class);
    }

    public function scopePending($query)
    {
        return $query->where('order_status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }
}
