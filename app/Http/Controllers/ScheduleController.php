<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Station;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()?->isStaff()) {
            return to_route('staff.transactions');
        }
        $request->session()->forget('pending_schedule');
        $request->validate(['asal' => 'nullable|integer', 'tujuan' => 'nullable|integer', 'tanggal' => 'nullable|date_format:Y-m-d']);
        $date = $request->date('tanggal');
        $schedules = Schedule::with(['origin', 'destination', 'locomotive' => fn ($q) => $q->withExists('coaches'), 'stops.station'])
            ->where('departure_at', '>', now())
            ->when($request->asal, fn ($q, $id) => $q->where('origin_station_id', $id))
            ->when($request->tujuan, fn ($q, $id) => $q->where('destination_station_id', $id))
            ->when($date, fn ($q) => $q->where('departure_at', '>=', $date)->where('departure_at', '<', $date->copy()->addDay()))
            ->orderBy('departure_at')->paginate(10)->withQueryString();

        return view('schedules.index', ['schedules' => $schedules, 'stations' => Station::orderBy('name')->get()]);
    }
}
