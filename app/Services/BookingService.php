<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Coach;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    private function reservedSeats(Schedule $schedule): Builder
    {
        return BookingSeat::whereHas('booking', fn ($q) => $q->where('schedule_id', $schedule->id)->holdingSeats());
    }

    public function getBookedSeats(Schedule $schedule): array
    {
        return $this->reservedSeats($schedule)->get(['coach_id', 'seat_number'])->groupBy('coach_id')
            ->map(fn ($seats) => $seats->pluck('seat_number')->all())->all();
    }

    public function create(User $user, array $data): Booking
    {
        return DB::transaction(function () use ($user, $data) {
            // Lock before the first read so concurrent purchases see the latest committed seats.
            $schedule = Schedule::lockForUpdate()->findOrFail($data['schedule_id']);
            $coach = Coach::where('locomotive_id', $schedule->locomotive_id)->lockForUpdate()->find($data['coach_id']);
            if (! $coach || $schedule->departure_at->lte(now())) {
                throw ValidationException::withMessages(['schedule' => 'Jadwal atau gerbong sudah tidak tersedia.']);
            }

            $numbers = array_column($data['passengers'], 'seat_number');
            $taken = $this->reservedSeats($schedule)->where('coach_id', $coach->id)->whereIn('seat_number', $numbers)->exists();
            if ($taken || array_diff($numbers, $coach->numbers())) {
                throw ValidationException::withMessages(['seats' => 'Kursi tidak tersedia. Silakan pilih kursi lain.']);
            }

            $booking = $user->bookings()->create([
                'code' => 'TRX-'.Str::upper(Str::random(12)),
                'schedule_id' => $schedule->id,
                'total' => $schedule->price * count($numbers),
                'status' => BookingStatus::Pending,
                'expires_at' => now()->addMinutes(config('booking.payment_minutes')),
            ]);
            foreach ($data['passengers'] as $passenger) {
                $booking->seats()->create([
                    'coach_id' => $coach->id,
                    'seat_number' => $passenger['seat_number'],
                    'passenger_name' => $passenger['passenger_name'],
                    'birth_date' => $passenger['birth_date'],
                    'gender' => $passenger['gender'],
                    'price' => $schedule->price,
                ]);
            }

            return $booking;
        }, 3);
    }

    public function pay(Booking $booking, string $method): void
    {
        $this->updatePending($booking, [
            'status' => BookingStatus::Paid, 'payment_method' => $method, 'paid_at' => now(),
        ]);
    }

    public function cancel(Booking $booking): void
    {
        $this->updatePending($booking, ['status' => BookingStatus::Cancelled, 'cancelled_at' => now()]);
    }

    private function updatePending(Booking $booking, array $changes): void
    {
        DB::transaction(function () use ($booking, $changes) {
            // Serialize last-second payments with new bookings on the same departure.
            Schedule::lockForUpdate()->findOrFail($booking->schedule_id);
            $updated = Booking::whereKey($booking->id)->where('status', BookingStatus::Pending)
                ->where('expires_at', '>', now())->update($changes);
            if (! $updated) {
                throw ValidationException::withMessages(['booking' => 'Transaksi telah kedaluwarsa atau sudah diproses.']);
            }
        }, 3);
    }

    public function verify(Booking $booking, User $staff): void
    {
        DB::transaction(function () use ($booking, $staff) {
            $locked = Booking::lockForUpdate()->findOrFail($booking->id);
            if ($locked->status !== BookingStatus::Paid) {
                throw ValidationException::withMessages(['booking' => 'Hanya transaksi yang menunggu verifikasi yang dapat diproses.']);
            }
            $locked->update(['status' => BookingStatus::Verified, 'verified_by' => $staff->id, 'verified_at' => now()]);
            foreach ($locked->seats as $seat) {
                $seat->ticket()->create([
                    'code' => 'TKT-'.Str::upper(Str::random(12)),
                    'qr_token' => Str::uuid()->toString(),
                    'issued_at' => now(),
                ]);
            }
        }, 3);
    }

    public function expirePending(): int
    {
        return Booking::where('status', BookingStatus::Pending)->where('expires_at', '<=', now())
            ->update(['status' => BookingStatus::Expired, 'cancelled_at' => now()]);
    }
}
