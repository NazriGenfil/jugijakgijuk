<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasMasterCode;

    const PREFIX = 'JDW';

    protected $fillable = ['locomotive_id', 'origin_station_id', 'destination_station_id', 'departure_at', 'arrival_at', 'price'];

    protected $casts = ['departure_at' => 'datetime', 'arrival_at' => 'datetime'];

    public function locomotive()
    {
        return $this->belongsTo(Locomotive::class);
    }

    public function origin()
    {
        return $this->belongsTo(Station::class, 'origin_station_id');
    }

    public function destination()
    {
        return $this->belongsTo(Station::class, 'destination_station_id');
    }

    public function stops()
    {
        return $this->hasMany(ScheduleStop::class)->orderBy('position');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function routeName(): string
    {
        return $this->origin->name.' — '.$this->destination->name;
    }

    public function duration(): string
    {
        $minutes = (int) $this->departure_at->diffInMinutes($this->arrival_at);

        return intdiv($minutes, 60).'j '.($minutes % 60).'m';
    }
}
