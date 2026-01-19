<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FailedPayment extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'event_type',
        'event_data',
        'package_slug',
        'amount',
        'error_message',
    ];

    protected $casts = [
        'event_data' => 'array',
        'amount' => 'decimal:2',
    ];
}
