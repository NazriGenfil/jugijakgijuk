<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Coach;
use App\Models\Locomotive;
use App\Models\Schedule;
use App\Models\Station;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class RailwayTestCase extends TestCase
{
    use RefreshDatabase;

    protected User $customer;

    protected User $staff;

    protected Schedule $schedule;

    protected Coach $coach;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->freezeSecond();
        $this->customer = User::factory()->create(['role' => 'pemesan']);
        $this->staff = User::factory()->create(['role' => 'petugas']);
        $train = Locomotive::create(['name' => 'Taksaka', 'type' => 'KAJJ']);
        $this->coach = $train->coaches()->create(['facilities' => ['AC'], 'class' => 'Ekonomi', 'number' => 1, 'capacity' => 9]);
        $this->schedule = $train->schedules()->create([
            'origin_station_id' => Station::create(['name' => 'Gambir'])->id,
            'destination_station_id' => Station::create(['name' => 'Bandung'])->id,
            'departure_at' => today()->addDay()->setTime(22, 0),
            'arrival_at' => today()->addDays(2)->setTime(3, 30),
            'price' => 125000,
        ]);
    }

    protected function order(array $seats = ['01A']): array
    {
        return [
            'schedule_id' => $this->schedule->id, 'coach_id' => $this->coach->id,
            'passengers' => array_map(fn ($seat) => [
                'seat_number' => $seat, 'passenger_name' => 'Nama '.$seat, 'gender' => 'Perempuan', 'birth_date' => '2000-02-18',
            ], $seats),
        ];
    }

    protected function reserve(array $seats = ['01A']): Booking
    {
        $this->actingAs($this->customer)->post('/pesan', $this->order($seats))->assertRedirect('/transaksi');

        return Booking::latest('id')->firstOrFail();
    }

    protected function pay(Booking $booking): void
    {
        $this->actingAs($this->customer)->post(route('transactions.pay', $booking), ['method' => 'E-Wallet'])->assertSessionHasNoErrors();
    }
}
