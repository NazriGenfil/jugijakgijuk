<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    use HasMasterCode;

    const PREFIX = 'ST';

    protected $fillable = ['name'];

    public function inUse(): bool
    {
        return Schedule::where('origin_station_id', $this->id)->orWhere('destination_station_id', $this->id)->exists()
            || ScheduleStop::where('station_id', $this->id)->exists();
    }
}
