<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Schedule;
use App\Services\BookingService;

class BookingController extends Controller
{
    public function create(Schedule $schedule, BookingService $service)
    {
        $schedule->load('locomotive.coaches', 'origin', 'destination');
        if ($schedule->departure_at->lte(now()) || $schedule->locomotive->coaches->isEmpty()) {
            return to_route('schedules.index')->withErrors(['schedule' => 'Jadwal atau gerbong sudah tidak tersedia.']);
        }
        $taken = $service->getBookedSeats($schedule);
        $choices = Schedule::with(['origin', 'destination'])->where('departure_at', '>', now())
            ->whereHas('locomotive.coaches')->orderBy('departure_at')->simplePaginate(10);

        return view('bookings.create', compact('schedule', 'taken', 'choices'));
    }

    public function store(StoreBookingRequest $request, BookingService $service)
    {
        $service->create($request->user(), $request->validated());

        return to_route('transactions.index')->with('success', 'Pesanan berhasil dibuat');
    }
}
