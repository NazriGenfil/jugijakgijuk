<?php

namespace App\Http\Controllers\Staff;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Support\Str;

class TicketValidationController extends Controller
{
    public function __invoke(?string $token = null)
    {
        $ticket = Str::isUuid($token ?? '') ? Ticket::where('qr_token', $token)->first() : null;
        $booking = $ticket?->seat->booking;
        $valid = $booking?->status === BookingStatus::Verified && $booking->schedule->arrival_at->isFuture();

        return view('staff.validation.index', compact('ticket', 'token', 'valid'));
    }
}
