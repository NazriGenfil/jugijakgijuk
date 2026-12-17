<?php

use App\Services\BookingService;
use Illuminate\Support\Facades\Schedule;

Schedule::call(fn () => app(BookingService::class)->expirePending())->everyMinute();
