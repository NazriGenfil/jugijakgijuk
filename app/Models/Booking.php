<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['code', 'schedule_id', 'total', 'expires_at', 'status', 'paid_at', 'payment_method', 'verified_by', 'verified_at', 'cancelled_at'];

    protected $casts = ['status' => BookingStatus::class, 'expires_at' => 'datetime', 'paid_at' => 'datetime', 'verified_at' => 'datetime', 'cancelled_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function seats()
    {
        return $this->hasMany(BookingSeat::class);
    }

    public function scopeHoldingSeats(Builder $query): void
    {
        $query->where(fn ($q) => $q->whereIn('status', [BookingStatus::Paid, BookingStatus::Verified])
            ->orWhere(fn ($q) => $q->where('status', BookingStatus::Pending)->where('expires_at', '>', now())));
    }

    public function currentStatus(): BookingStatus
    {
        return $this->status === BookingStatus::Pending && $this->expires_at->lte(now())
            ? BookingStatus::Expired : $this->status;
    }
}
