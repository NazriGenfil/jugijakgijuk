<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Models\Ticket;
use Dompdf\Dompdf;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $history = $request->query('tab') === 'riwayat';
        $all = Ticket::whereHas('seat.booking', fn ($q) => $q->where('user_id', $request->user()->id)
            ->where('status', BookingStatus::Verified));
        $now = now();
        $active = (clone $all)->whereHas('seat.booking.schedule', fn ($q) => $q->where('arrival_at', '>', $now))->count();
        $past = $all->count() - $active;
        $tickets = $all->whereHas('seat.booking.schedule', fn ($q) => $q->where('arrival_at', $history ? '<=' : '>', $now))
            ->with(['seat.coach', 'seat.booking.schedule.origin', 'seat.booking.schedule.destination', 'seat.booking.schedule.locomotive'])
            ->latest('id')->paginate(8)->withQueryString();

        return view('tickets.index', compact('tickets', 'history', 'active', 'past'));
    }

    public function download(Ticket $ticket)
    {
        $seat = $ticket->seat;
        $schedule = $seat->booking->schedule;
        $pdf = new Dompdf;
        $pdf->setPaper('A5', 'landscape');
        $pdf->loadHtml(view('tickets.pdf', compact('ticket', 'seat', 'schedule'))->render(), 'UTF-8');
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$ticket->code.'.pdf"',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
