<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RatePlan extends Model
{
    protected $fillable = ['room_type_id', 'name', 'meal_type'];

    public function roomType()
    {
        return $this->belongsTo(\App\Models\RoomType::class);
    }
}