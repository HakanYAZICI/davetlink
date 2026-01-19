<?php

namespace App\Modules\Gift\Models;

use Illuminate\Database\Eloquent\Model;

class GiftItem extends Model
{
    protected $guarded = [];

    public function event()
    {
        return $this->belongsTo(\App\Modules\Event\Models\Event::class);
    }
}
