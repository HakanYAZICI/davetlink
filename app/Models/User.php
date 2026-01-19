<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, \Spatie\Permission\Traits\HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'plan_slug',
        'couple_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    /**
     * Get the events for the user.
     */
    public function events(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Modules\Event\Models\Event::class);
    }

    /**
     * Get the couple for the user.
     */
    public function couple(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Couple::class);
    }
    
    /**
     * Upgrade user's plan
     */
    public function upgradePlan(string $planSlug): void
    {
        $this->update(['plan_slug' => $planSlug]);
    }
    
    /**
     * Check if user can upgrade
     */
    public function canUpgrade(): bool
    {
        return $this->plan_slug === 'temel' || $this->plan_slug === null;
    }
    
    /**
     * Check if user has free plan
     */
    public function hasFreePlan(): bool
    {
        return $this->plan_slug === 'temel' || $this->plan_slug === null;
    }
}
