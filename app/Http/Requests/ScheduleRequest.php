<?php

namespace App\Http\Requests;

use Carbon\CarbonInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class ScheduleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'origin_station_id' => 'required|integer|exists:stations,id',
            'destination_station_id' => 'required|integer|different:origin_station_id|exists:stations,id',
            'locomotive_id' => 'required|integer|exists:locomotives,id',
            'date' => 'required|date_format:Y-m-d',
            'departure' => 'required|date_format:H:i',
            'arrival' => 'required|date_format:H:i|different:departure',
            'price' => 'required|integer|min:1|max:'.intdiv(4294967295, config('booking.max_seats')),
            'stop_times' => 'sometimes|array',
            'stop_times.*' => 'array:arrival,departure',
            'stop_times.*.arrival' => 'nullable|date_format:H:i',
            'stop_times.*.departure' => 'nullable|date_format:H:i',
            'stops' => 'sometimes|array|list',
            'stops.*' => ['required', 'integer', 'distinct', 'exists:stations,id', 'different:origin_station_id', 'different:destination_station_id'],
        ];
    }

    public function stopsFor(CarbonInterface $start, CarbonInterface $end): array
    {
        $previous = $start;
        $stops = [];
        foreach ($this->validated('stops', []) as $index => $station) {
            $stop = ['station_id' => (int) $station, 'position' => $index + 1];
            foreach (['arrival', 'departure'] as $field) {
                $clock = $this->validated("stop_times.$station.$field");
                $time = null;
                if ($clock) {
                    $time = $start->copy()->setTimeFromTimeString($clock);
                    if ($time->lt($start)) {
                        $time->addDay();
                    }
                    if ($time->lte($previous) || $time->gte($end)) {
                        throw ValidationException::withMessages(['stops' => 'Waktu pemberhentian harus berurutan dan berada dalam waktu perjalanan.']);
                    }
                    $previous = $time;
                }
                $stop[$field.'_at'] = $time?->toDateTimeString();
            }
            $stops[] = $stop;
        }

        return $stops;
    }
}
