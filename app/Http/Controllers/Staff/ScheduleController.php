<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\ScheduleRequest;
use App\Models\Locomotive;
use App\Models\Schedule;
use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $term = '%'.trim($request->string('q')).'%';
        $rows = Schedule::with(['origin', 'destination', 'locomotive', 'stops.station'])
            ->where('code', 'like', $term)
            ->orWhereHas('origin', fn ($q) => $q->where('name', 'like', $term))
            ->orWhereHas('destination', fn ($q) => $q->where('name', 'like', $term))
            ->orWhereHas('locomotive', fn ($q) => $q->where('code', 'like', $term)->orWhere('name', 'like', $term))
            ->latest('departure_at')->paginate(15)->withQueryString();

        return view('staff.master.index', ['type' => 'jadwal', 'title' => 'Jadwal & Pemberhentian', 'rows' => $rows,
            'nextCode' => Schedule::nextCode(), 'columns' => ['ID Jadwal', 'Stasiun Asal', 'Berangkat', 'Stasiun Tujuan', 'Tiba', 'Lokomotif', 'Tanggal', 'Harga', 'Pemberhentian antara'],
            'text' => 'Susun jadwal perjalanan dan urutan pemberhentian.', 'trains' => Locomotive::orderBy('code')->get(),
            'stations' => Station::orderBy('id')->get()]);
    }

    public function store(ScheduleRequest $request)
    {
        return $this->update($request, new Schedule);
    }

    public function update(ScheduleRequest $request, Schedule $schedule)
    {
        $data = $request->safe()->only(['locomotive_id', 'origin_station_id', 'destination_station_id', 'price']);
        $data['departure_at'] = $request->date('date')->setTimeFromTimeString($request->departure);
        $data['arrival_at'] = $request->date('date')->setTimeFromTimeString($request->arrival);
        if ($data['arrival_at']->lt($data['departure_at'])) {
            $data['arrival_at']->addDay();
        }
        $stops = $request->stopsFor($data['departure_at'], $data['arrival_at']);
        DB::transaction(function () use ($schedule, $data, $stops) {
            $record = $schedule->exists ? Schedule::lockForUpdate()->findOrFail($schedule->id) : $schedule;
            $record->fill($data);
            $previous = $record->exists ? $record->stops()->get()->map(fn ($stop) => [
                'station_id' => $stop->station_id, 'position' => $stop->position,
                'arrival_at' => $stop->arrival_at?->toDateTimeString(), 'departure_at' => $stop->departure_at?->toDateTimeString(),
            ])->all() : [];
            $stopsChanged = $stops !== $previous;
            $routeChanged = $record->isDirty(['locomotive_id', 'origin_station_id', 'destination_station_id', 'departure_at', 'arrival_at']);
            if ($record->exists && ($routeChanged || $stopsChanged) && $record->bookings()->exists()) {
                throw ValidationException::withMessages(['schedule' => 'Jadwal sudah memiliki transaksi. Hanya harga untuk pemesanan baru yang bisa diubah.']);
            }
            $record->save();
            if ($stopsChanged) {
                $record->stops()->delete();
                $record->stops()->createMany($stops);
            }
        });

        return back()->with('success', 'Data jadwal berhasil disimpan');
    }

    public function destroy(Schedule $schedule)
    {
        return DB::transaction(function () use ($schedule) {
            $record = Schedule::lockForUpdate()->findOrFail($schedule->id);
            if ($record->bookings()->exists()) {
                return back()->withErrors(['schedule' => 'Jadwal yang sudah memiliki transaksi tidak dapat dihapus.']);
            }
            $record->delete();

            return to_route('staff.jadwal.index')->with('success', 'Jadwal berhasil dihapus');
        });
    }
}
