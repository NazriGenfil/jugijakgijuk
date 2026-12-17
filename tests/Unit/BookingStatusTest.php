<?php

namespace Tests\Unit;

use App\Enums\BookingStatus;
use PHPUnit\Framework\TestCase;

class BookingStatusTest extends TestCase
{
    public function test_database_tracks_expiry_but_customers_see_cancellation(): void
    {
        $this->assertNotSame(BookingStatus::Expired, BookingStatus::Cancelled);
        $this->assertSame('Dibatalkan', BookingStatus::Expired->label());
        $this->assertSame(BookingStatus::Cancelled->label(), BookingStatus::Expired->label());
    }
}
