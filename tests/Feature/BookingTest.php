<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Locomotive;
use App\Models\User;
use App\Services\BookingService;

class BookingTest extends RailwayTestCase
{
    public function test_server_computes_total_and_stores_each_passenger(): void
    {
        $this->actingAs($this->customer)->get('/pesan/'.$this->schedule->id)->assertOk()->assertSee('03A')->assertDontSee('03B');
        $this->post('/pesan', $this->order(['01A', '01B', '02A', '03A']) + ['total' => 1, 'user_id' => 999, 'status' => 'verified'])
            ->assertRedirect('/transaksi');
        $booking = Booking::sole();
        $this->assertSame(500000, $booking->total);
        $this->assertSame($this->customer->id, $booking->user_id);
        $this->assertSame('pending', $booking->status->value);
        $this->assertSame(4, $booking->seats()->count());
        $this->assertTrue($booking->expires_at->eq(now()->addHour()));
        $this->assertDatabaseHas('booking_seats', ['seat_number' => '03A', 'passenger_name' => 'Nama 03A', 'gender' => 'Perempuan', 'birth_date' => '2000-02-18', 'price' => 125000]);
    }

    public function test_booking_rechecks_availability_for_the_correct_train_and_schedule(): void
    {
        $first = $this->reserve();
        $second = $this->schedule->replicate(['code']);
        $second->departure_at = today()->addDays(3);
        $second->arrival_at = today()->addDays(4);
        $second->save();
        $this->actingAs(User::factory()->create())->post('/pesan', $this->order(['01B', '01A']))->assertSessionHasErrors('seats');
        $this->assertDatabaseCount('booking_seats', 1);
        $data = $this->order();
        $data['schedule_id'] = $second->id;
        $this->post('/pesan', $data)->assertRedirect('/transaksi');
        $this->assertDatabaseCount('bookings', 2);
        $this->assertSame([$this->coach->id => ['01A']], app(BookingService::class)->getBookedSeats($this->schedule));
        $this->actingAs($this->customer)->patch(route('transactions.cancel', $first))->assertSessionHasNoErrors();
        $this->reserve();
    }

    public function test_limits_seats_and_rejects_invalid_coach_and_departed_journey(): void
    {
        $this->actingAs($this->customer);
        foreach ([[], ['01A', '01A'], ['01A', '01B', '01C', '01D', '02A'], ['03B']] as $seats) {
            $this->post('/pesan', $this->order($seats))->assertSessionHasErrors();
        }
        $other = Locomotive::create(['name' => 'Lain', 'type' => 'MRT']);
        $coach = $other->coaches()->create(['facilities' => [], 'number' => 1, 'capacity' => 30, 'class' => 'Bisnis']);
        $this->post('/pesan', ['coach_id' => $coach->id] + $this->order())->assertSessionHasErrors('schedule');
        $this->travelTo($this->schedule->departure_at);
        $this->post('/pesan', $this->order())->assertSessionHasErrors('schedule');
        $this->get('/jadwal')->assertDontSee('Taksaka');
        $this->assertDatabaseCount('bookings',0);
    }
}
