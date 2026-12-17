<?php

namespace Tests\Feature;

use App\Models\Coach;
use App\Models\Locomotive;
use App\Models\Schedule;
use App\Models\Station;

class MasterDataTest extends RailwayTestCase
{
    public function test_staff_manages_stations_and_locomotives_and_cannot_remove_dependencies(): void
    {
        $this->actingAs($this->staff);
        foreach (['stasiun', 'lokomotif', 'gerbong', 'jadwal'] as $uri) {
            $this->get('/petugas/'.$uri)->assertOk()->assertSee('Simpan Data');
        }
        $this->post('/petugas/stasiun', ['name' => 'Solo'])->assertSessionHasNoErrors();
        $station = Station::whereName('Solo')->firstOrFail();
        $this->patch('/petugas/stasiun/'.$station->id, ['name' => 'Solo Balapan'])->assertSessionHasNoErrors();
        $this->get('/petugas/stasiun?q=Solo')->assertSee('Solo Balapan')->assertDontSee('Gambir');
        $this->delete('/petugas/stasiun/'.$station->id)->assertSessionHasNoErrors();
        $this->assertModelMissing($station);
        $this->delete('/petugas/stasiun/'.$this->schedule->origin_station_id)->assertSessionHasErrors();
        $this->delete('/petugas/lokomotif/'.$this->coach->locomotive_id)->assertSessionHasErrors();
        $this->post('/petugas/lokomotif', ['name' => 'Lokal', 'type' => 'KRL'])->assertSessionHasNoErrors();
        $train = Locomotive::whereName('Lokal')->firstOrFail();
        $this->patch('/petugas/lokomotif/'.$train->id, ['name' => 'Regional', 'type' => 'KAJJ'])->assertSessionHasNoErrors();
        $this->delete('/petugas/lokomotif/'.$train->id)->assertSessionHasNoErrors();
        $this->assertModelMissing($train);
    }

    public function test_coach_numbers_are_unique_per_train(): void
    {
        $details = ['locomotive_id' => $this->coach->locomotive_id, 'capacity' => 11, 'class' => 'Bisnis', 'facilities' => ['WiFi']];
        $this->actingAs($this->staff)->post('/petugas/gerbong', $details + ['number' => 1])->assertSessionHasErrors('number');
        $this->post('/petugas/gerbong', $details + ['number' => 2])->assertSessionHasNoErrors();
        $coach = Coach::whereNumber(2)->firstOrFail();
        $this->assertCount(11, $coach->numbers());
        $this->patch('/petugas/gerbong/'.$coach->id, ['number' => 5] + $details)->assertSessionHasNoErrors();
        $this->delete('/petugas/gerbong/'.$coach->id)->assertSessionHasNoErrors();
        $this->assertModelMissing($coach);
    }

    public function test_staff_creates_overnight_schedule_with_ordered_stops_and_filters_by_date(): void
    {
        $this->actingAs($this->staff);
        $via = Station::create(['name' => 'Cikampek']);
        $data = $this->schedule->only('origin_station_id', 'destination_station_id', 'locomotive_id', 'price') + [
            'date' => today()->addDays(3)->toDateString(), 'departure' => '23:15', 'arrival' => '04:50', 'stops' => [$via->id],
        ];
        $this->post('/petugas/jadwal', ['stops' => [$data['origin_station_id']]] + $data)->assertSessionHasErrors('stops.0');
        $this->post('/petugas/jadwal', $data + ['stop_times' => [$via->id => ['arrival' => '05:30']]])->assertSessionHasErrors('stops');
        $data['stop_times'] = [$via->id => ['arrival' => '00:25', 'departure' => '00:30']];
        $this->post('/petugas/jadwal', $data)->assertSessionHasNoErrors();
        $schedule = Schedule::latest('id')->firstOrFail();
        $this->assertSame('5j 35m', $schedule->duration());
        $this->assertTrue($schedule->stops->sole()->arrival_at->isSameDay($schedule->arrival_at));
        $this->assertSame('Cikampek', $schedule->stops->sole()->station->name);
        $this->delete('/petugas/stasiun/'.$via->id)->assertSessionHasErrors();
        $this->actingAs($this->customer)->get('/jadwal?tanggal='.$data['date'].'&asal='.$data['origin_station_id'])
            ->assertOk()->assertSee('Cikampek')->assertSee('00:25')->assertSee('00:30')->assertSee('1 perjalanan ditemukan');
        $this->actingAs($this->staff)->patch('/petugas/jadwal/'.$schedule->id, ['stops' => []] + $data)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('schedule_stops', 0);
        $this->delete('/petugas/jadwal/'.$schedule->id)->assertSessionHasNoErrors();
        $this->assertModelMissing($schedule);
    }

    public function test_booking_protects_schedule_and_preserves_original_price(): void
    {
        $booking = $this->reserve();
        $data = $this->schedule->only('origin_station_id', 'destination_station_id', 'locomotive_id') + [
            'price' => 500000, 'date' => $this->schedule->departure_at->toDateString(), 'departure' => '22:00', 'arrival' => '03:30',
        ];
        $url = '/petugas/jadwal/'.$this->schedule->id;
        $this->actingAs($this->staff)->delete($url)->assertSessionHasErrors();
        $this->patch($url, ['arrival' => '05:30'] + $data)->assertSessionHasErrors('schedule');
        $this->patch($url, $data)->assertSessionHasNoErrors();
        $this->assertSame(500000, $this->schedule->refresh()->price);
        $this->assertSame(125000, $booking->refresh()->total);
        $this->assertSame(125000, $booking->seats->sole()->price);
        $this->delete('/petugas/gerbong/'.$this->coach->id)->assertSessionHasErrors();
    }
}
