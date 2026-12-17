<?php

namespace App\Http\Controllers\Staff;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Ticket;
use App\Services\BookingService;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->string('q'));
        $bookings = Booking::with(['user', 'schedule.origin', 'schedule.destination', 'schedule.locomotive', 'seats.coach', 'seats.ticket', 'verifier'])
            ->when($query !== '', fn ($q) => $q->where(fn ($q) => $q->where('code', 'like', "%$query%")
                ->orWhereHas('user', fn ($q) => $q->where('name', 'like', "%$query%"))))
            ->latest('id')->paginate(15)->withQueryString();

        return view('staff.transactions.index', [
            'bookings' => $bookings,
            'pending' => Booking::where('status', BookingStatus::Paid)->count(),
            'verified' => Booking::where('verified_at', '>=', today())->where('verified_at', '<', today()->addDay())->count(),
            'issued' => Ticket::count(),
        ]);
    }

    public function verify(Request $request, Booking $booking, BookingService $service)
    {
        $service->verify($booking, $request->user());

        return back()->with('success','Pembayaran berhasil diverifikasi');
    }
}
