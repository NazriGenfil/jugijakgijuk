<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Locomotive extends Model
{
    use HasMasterCode;

    const PREFIX = 'CC';

    protected $fillable = ['name', 'type'];

    public function coaches()
    {
        return $this->hasMany(Coach::class)->orderBy('number');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
