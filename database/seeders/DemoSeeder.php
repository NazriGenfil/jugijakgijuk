<?php

namespace Database\Seeders;

use App\Models\Locomotive;
use App\Models\Station;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal() || ! config('seeding.demo_password')) {
            return;
        }
        User::firstOrCreate(['email' => 'andi@jugijakgijuk.test'], [
            'name' => 'Andi Nugraha', 'role' => 'pemesan', 'password' => config('seeding.demo_password'),
        ]);
        $stations = Station::pluck('id', 'code');
        foreach ([
            ['CC006', 'ST012', 'ST009', '08:00', '15:05', 185000, ['ST014']],
            ['CC002', 'ST008', 'ST010', '10:30', '18:45', 275000, ['ST005', 'ST009']],
            ['CC001', 'ST008', 'ST013', '22:10', '03:25', 240000, ['ST005', 'ST007']],
        ] as [$code,$origin,$destination,$start,$end,$price,$via]) {
            $train = Locomotive::whereCode($code)->firstOrFail();
            foreach (config('booking.classes') as $i => $class) {
                $train->coaches()->firstOrCreate(['number' => $i + 1], [
                    'capacity' => 24 + 4 * $i, 'class' => $class, 'facilities' => array_slice(config('booking.facilities'), $i),
                ]);
            }
            $departure = today()->addDay()->setTimeFromTimeString($start);
            $arrival = today()->addDays($end < $start ? 2 : 1)->setTimeFromTimeString($end);
            $schedule = $train->schedules()->firstOrCreate(['departure_at' => $departure], [
                'origin_station_id' => $stations[$origin], 'destination_station_id' => $stations[$destination],
                'arrival_at' => $arrival, 'price' => $price,
            ]);
            if ($schedule->wasRecentlyCreated) {
                foreach ($via as $i => $station) {
                    $time = $departure->copy()->addHours(2 * ($i + 1));
                    $schedule->stops()->create(['station_id' => $stations[$station], 'position' => $i + 1,
                        'arrival_at' => $time, 'departure_at' => $time->copy()->addMinutes(5)]);
                }
            }
        }
    }
}
