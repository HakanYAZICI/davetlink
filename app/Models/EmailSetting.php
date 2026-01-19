<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailSetting extends Model
{
    protected $fillable = [
        'provider',
        'resend_api_key',
        'sender_api_key',
        'from_address',
        'from_name',
        'backup_enabled',
    ];

    protected $casts = [
        'backup_enabled' => 'boolean',
    ];

    protected $hidden = [
        'resend_api_key',
        'sender_api_key',
    ];

    public static function current()
    {
        return static::first() ?? new static([
            'provider' => 'failover',
            'from_address' => 'noreply@bildirim.davetlink.tr',
            'from_name' => 'DavetLink',
            'backup_enabled' => true,
        ]);
    }
}
