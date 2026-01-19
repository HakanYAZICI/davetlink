<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commission extends Model
{
    protected $fillable = [
        'dealer_id',
        'event_id',
        'product_id',
        'customer_name',
        'customer_phone',
        'event_type',
        'sale_amount',
        'commission_rate',
        'commission_amount',
        'status',
        'notes',
        'approved_at',
        'paid_at',
    ];

    protected $casts = [
        'sale_amount' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'approved_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_PAID = 'paid';
    public const STATUS_CANCELLED = 'cancelled';

    public const EVENT_TYPES = [
        'wedding' => 'Düğün',
        'engagement' => 'Nişan',
        'birthday' => 'Doğum Günü',
        'circumcision' => 'Sünnet',
    ];

    public function dealer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dealer_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Event\Models\Event::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function getEventTypeLabelAttribute(): string
    {
        return self::EVENT_TYPES[$this->event_type] ?? $this->event_type;
    }

    public function getStatusLabelAttribute(): string
    {
        $labels = [
            'pending' => 'Bekliyor',
            'approved' => 'Onaylı',
            'paid' => 'Ödendi',
            'cancelled' => 'İptal',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    /**
     * Calculate commission amount based on sale amount and rate
     */
    public static function calculateCommission(float $saleAmount, float $rate = 20): float
    {
        return round($saleAmount * ($rate / 100), 2);
    }
}
