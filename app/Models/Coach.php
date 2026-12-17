<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coach extends Model
{
    use HasMasterCode;

    const PREFIX = 'GRB';

    protected $fillable = ['number', 'class', 'capacity', 'facilities', 'locomotive_id'];

    protected $casts = ['facilities' => 'array'];

    public function locomotive()
    {
        return $this->belongsTo(Locomotive::class);
    }

    public function seats()
    {
        return $this->hasMany(BookingSeat::class);
    }

    public function numbers(): array
    {
        $columns = config('booking.seat_columns');
        $width = count($columns);
        $numbers = [];
        for ($i = 0; $i < $this->capacity; $i++) {
            $numbers[] = sprintf('%02d%s', intdiv($i, $width) + 1, $columns[$i % $width]);
        }

        return $numbers;
    }
}
