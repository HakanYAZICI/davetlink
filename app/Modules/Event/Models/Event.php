<?php

namespace App\Modules\Event\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $guarded = [];

    protected $casts = [
        'location' => 'array',
        'date' => 'date',
        'time' => 'datetime',
        'gift_settings' => 'array',
        'album_expires_at' => 'datetime',
        'is_free' => 'boolean',
        'show_gift_section' => 'boolean',
        'show_flower_section' => 'boolean',
    ];

    protected $appends = ['og_image_url'];

    public function guests()
    {
        return $this->hasMany(\App\Modules\Guest\Models\Guest::class);
    }

    public function giftItems()
    {
        return $this->hasMany(\App\Modules\Gift\Models\GiftItem::class);
    }

    public function flowerOrders()
    {
        return $this->hasMany(\App\Modules\Gift\Models\FlowerOrder::class);
    }

    public function photos()
    {
        return $this->hasMany(\App\Modules\Event\Models\Photo::class);
    }

    public function design()
    {
        return $this->hasOne(\App\Models\InvitationDesign::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function dealer()
    {
        return $this->belongsTo(\App\Models\User::class, 'dealer_id');
    }

    /**
     * Check if invitation should show attribution
     */
    public function shouldShowAttribution(): bool
    {
        return $this->is_free;
    }

    /**
     * Get attribution text for free invitations
     */
    public function getAttributionText(): string
    {
        if (!$this->is_free) {
            return '';
        }

        if ($this->dealer_id && $this->dealer) {
            $dealerName = $this->dealer->name;
            return "Bu davetiye {$dealerName} tarafından davetlink.tr kullanılarak ücretsiz oluşturulmuştur.";
        }

        return "Bu davetiye davetlink.tr kullanılarak ücretsiz oluşturulmuştur.";
    }

    /**
     * Get OG image URL accessor
     */
    public function getOgImageUrlAttribute(): ?string
    {
        if (!$this->og_image_path) {
            return null;
        }

        return asset('storage/' . $this->og_image_path);
    }
}
