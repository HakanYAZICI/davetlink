<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'amount',
        'currency',
        'status',
        'provider',
        'provider_reference',
        'metadata',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($payment) {
            // Auto-set user_ip if available
            if (request()->ip()) {
                // Note: user_ip column doesn't exist in current schema
            }
        });
    }

    /**
     * Get the user that owns the payment
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    /**
     * Get the product associated with this payment
     */
    public function product()
    {
        return $this->belongsTo(\App\Models\Product::class);
    }

    /**
     * Check if payment is successful
     */
    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    /**
     * Check if payment is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if payment has failed
     */
    public function hasFailed(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * Mark payment as paid
     */
    public function markAsPaid(string $transactionId = null, array $paymentData = null): self
    {
        $this->update([
            'status' => 'paid',
            'provider_reference' => $transactionId ?? $this->provider_reference,
        ]);

        return $this;
    }

    /**
     * Mark payment as failed
     */
    public function markAsFailed(string $reason = null): self
    {
        $this->update([
            'status' => 'failed',
        ]);

        return $this;
    }
}
