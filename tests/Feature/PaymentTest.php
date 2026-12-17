<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Ticket;
use App\Models\User;
use App\Services\BookingService;

class PaymentTest extends RailwayTestCase
{
    public function test_expiry_at_sixty_minutes_does_not_depend_on_scheduler(): void
    {
        $reservation = $this->reserve();
        $this->travel(59)->minutes();
        $this->get('/transaksi?filter=aktif')->assertSee($reservation->code);
        $this->post('/pesan', $this->order())->assertSessionHasErrors('seats');
        $this->travel(1)->minute();
        $this->post(route('transactions.pay', $reservation), ['method' => 'Transfer Bank'])->assertSessionHasErrors('booking');
        $this->get('/transaksi?filter=dibatalkan')->assertOk()->assertSee($reservation->code);
        $this->get('/transaksi?filter=aktif')->assertDontSee($reservation->code);
        $this->reserve();
        $this->assertSame(1, app(BookingService::class)->expirePending());
        $this->assertSame(BookingStatus::Expired, $reservation->refresh()->status);
        $this->assertNotNull($reservation->cancelled_at);
        $this->assertSame(0, app(BookingService::class)->expirePending());
    }

    public function test_paid_booking_cannot_be_cancelled_or_expire_during_verification(): void
    {
        $reservation = $this->reserve();
        $this->post(route('transactions.pay', $reservation), ['method' => 'invalid'])->assertSessionHasErrors('method');
        $this->pay($reservation);
        $this->patch(route('transactions.cancel', $reservation))->assertSessionHasErrors('booking');
        $this->travel(90)->minutes();
        $this->assertSame(0, app(BookingService::class)->expirePending());
        $this->assertSame(BookingStatus::Paid, $reservation->refresh()->status);
        $this->assertSame('E-Wallet', $reservation->payment_method);
        $this->post('/pesan', $this->order())->assertSessionHasErrors('seats');
    }

    public function test_owner_only_and_no_verification_before_payment(): void
    {
        $reservation = $this->reserve();
        $this->actingAs(User::factory()->create())->get('/transaksi')->assertDontSee($reservation->code);
        $this->post(route('transactions.pay', $reservation), ['method' => 'E-Wallet'])->assertForbidden();
        $this->patch(route('transactions.cancel', $reservation))->assertForbidden();
        $this->post(route('staff.verify', $reservation))->assertForbidden();
        $this->actingAs($this->staff)->post(route('staff.verify', $reservation))->assertSessionHasErrors('booking');
        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_verification_issues_one_individual_ticket_per_seat_and_pdf_is_private(): void
    {
        $booking = $this->reserve(['01A', '02B']);
        $this->pay($booking);
        $this->actingAs($this->staff)->get('/petugas/transaksi?q='.$booking->code)->assertOk()->assertSee('Nama 02B');
        $this->post(route('staff.verify', $booking))->assertSessionHasNoErrors();
        $this->post(route('staff.verify', $booking))->assertSessionHasErrors('booking');
        $this->assertSame($this->staff->id, $booking->refresh()->verified_by);
        $this->assertSame(BookingStatus::Verified, $booking->status);
        $this->assertSame(2, Ticket::distinct()->count('qr_token'));
        $ticket = Ticket::firstOrFail();
        $qr = route('staff.validate', $ticket->qr_token);
        $this->get($qr)->assertOk()->assertSee('Tiket valid')->assertSee('Nama 01A');
        $this->get(route('staff.validate', 'invalid'))->assertSee('Kode QR tidak terdaftar');
        $this->actingAs($this->customer)->get('/tiket')->assertOk()->assertSee('Nama 01A')->assertSee('Nama 02B')->assertSee('data:image/png;base64');
        $this->get($qr)->assertForbidden();
        $pdf = route('tickets.download', $ticket);
        $file = $this->get($pdf)->assertOk()->assertDownload($ticket->code.'.pdf')->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $file->getContent());
        $this->actingAs(User::factory()->create())->get($pdf)->assertForbidden();
        $this->get('/tiket')->assertDontSee($ticket->code);
        $this->travelTo($this->schedule->departure_at->addHours(3));
        $this->actingAs($this->customer)->get('/tiket')->assertSee($ticket->code);
        $this->travelTo($this->schedule->arrival_at);
        $this->get('/tiket')->assertDontSee($ticket->code);
        $this->get('/tiket?tab=riwayat')->assertSee($ticket->code)->assertSee('Perjalanan selesai');
        $this->actingAs($this->staff)->get($qr)->assertSee('Tiket tidak aktif');
    }
}
