<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerApplication extends Model
{
    protected $fillable = [
        'company_name',
        'contact_name',
        'email',
        'phone',
        'partner_type',
        'city',
        'address',
        'tax_no',
        'website',
        'social_media',
        'message',
        'expected_monthly_sales',
        'status',
        'admin_notes',
        'approved_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'expected_monthly_sales' => 'integer',
    ];

    public const TYPE_ORGANIZER = 'organizer';
    public const TYPE_VENUE = 'venue';
    public const TYPE_DEALER = 'dealer';
    public const TYPE_PHOTOGRAPHER = 'photographer';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public static function partnerTypes(): array
    {
        return [
            self::TYPE_ORGANIZER => 'Organizatör',
            self::TYPE_VENUE => 'Düğün Salonu',
            self::TYPE_DEALER => 'Bayi',
            self::TYPE_PHOTOGRAPHER => 'Fotoğrafçı',
        ];
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function getPartnerTypeLabelAttribute(): string
    {
        return self::partnerTypes()[$this->partner_type] ?? $this->partner_type;
    }
}
