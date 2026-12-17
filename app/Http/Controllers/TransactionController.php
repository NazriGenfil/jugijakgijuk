<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->bookings();
        $total = $query->count();
        match ($request->query('filter')) {
            'aktif' => $query->holdingSeats()->where('status', '!=', BookingStatus::Verified),
            'selesai' => $query->where('status', BookingStatus::Verified),
            'dibatalkan' => $query->whereNot(fn ($q) => $q->holdingSeats()),
            default => null,
        };
        $bookings = $query->with(['schedule.origin', 'schedule.destination', 'schedule.locomotive', 'seats.coach', 'verifier'])
            ->latest('id')->paginate(10)->withQueryString();

        return view('transactions.index', compact('bookings', 'total'));
    }

    public function pay(Request $request, Booking $booking, BookingService $service)
    {
        $data = $request->validate(['method' => ['required', Rule::in(config('booking.methods'))]]);
        $service->pay($booking, $data['method']);

        return back()->with('success', 'Pembayaran dikirim untuk diverifikasi');
    }

    public function cancel(Booking $booking, BookingService $service)
    {
        $service->cancel($booking);

        return back()->with('success', 'Transaksi berhasil dibatalkan');
    }
}
