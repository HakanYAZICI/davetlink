<?php

namespace App\Modules\Guest\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $guarded = [];

    public function event()
    {
        return $this->belongsTo(\App\Modules\Event\Models\Event::class);
    }
}
