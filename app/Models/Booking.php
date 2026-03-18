<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'room_type_id',
        'check_in',
        'check_out',
        'rooms_booked'
    ];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }
}