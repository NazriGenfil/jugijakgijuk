<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleStop extends Model
{
    protected $fillable = ['station_id', 'position', 'arrival_at', 'departure_at'];

    protected $casts = ['arrival_at' => 'datetime', 'departure_at' => 'datetime'];

    public function station()
    {
        return $this->belongsTo(Station::class);
    }
}
