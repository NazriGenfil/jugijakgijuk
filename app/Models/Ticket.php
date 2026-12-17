<?php

namespace App\Models;

use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = ['code', 'qr_token', 'issued_at'];

    protected $casts = ['issued_at' => 'datetime'];

    public function seat()
    {
        return $this->belongsTo(BookingSeat::class, 'booking_seat_id');
    }

    public function qrImage(): string
    {
        $url = route('staff.validate', $this->qr_token);

        return (new PngWriter)->write(new QrCode(data: $url, encoding: new Encoding('ISO-8859-1'), size: 396, margin: 48))->getDataUri();
    }
}
