<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Couple extends Model
{
    protected $fillable = [
        'partner1_name',
        'partner2_name',
        'slug',
    ];

    /**
     * Get the users (couple members) for this couple
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get all events for this couple
     */
    public function events()
    {
        return $this->hasMany(\App\Modules\Event\Models\Event::class);
    }

    /**
     * Generate couple name
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->partner1_name . ' & ' . $this->partner2_name;
    }
}
