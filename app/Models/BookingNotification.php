<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingNotification extends Model
{
    protected $fillable = [
        'booking_id',
        'message',
        'is_read',
    ];

    public function booking()
    {
        return $this->belongsTo(\App\Models\Booking::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    protected $casts = [
        'is_read' => 'boolean',
    ];


}

