<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingSeat extends Model
{
    protected $fillable = ['coach_id', 'seat_number', 'passenger_name', 'birth_date', 'gender', 'price'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function ticket()
    {
        return $this->hasOne(Ticket::class);
    }

    public function label(): string
    {
        return $this->coach->code.'-'.$this->seat_number;
    }
}
