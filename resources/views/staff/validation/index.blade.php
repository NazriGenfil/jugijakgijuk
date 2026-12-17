@extends('layouts.staff')
@section('title','Validasi Tiket')
@section('content')
<x-page-header eyebrow="Layanan petugas" title="Validasi Tiket" text="Pindai kode QR pada tiket penumpang untuk memeriksa data perjalanan."/>
<div class="panel validation">
    @if ($token)
        @if ($ticket)
            <span class="badge {{ $valid ? 'badge-green' : 'badge-gray' }}">{{ $valid ? 'Tiket valid' : 'Tiket tidak aktif' }}</span>
            <h2>{{ $ticket->seat->passenger_name }}</h2>
            <div class="detail-list">
                <p>Nomor tiket <b>{{ $ticket->code }}</b></p>
                <p>Perjalanan <b>{{ $ticket->seat->booking->schedule->routeName() }}</b></p>
                <p>Keberangkatan <b>{{ $ticket->seat->booking->schedule->departure_at->translatedFormat('j M Y, H:i') }}</b></p>
                <p>Gerbong / Kursi <b>{{ $ticket->seat->label() }}</b></p>
            </div>
        @else
            <p role="alert">Kode QR tidak terdaftar.</p>
        @endif
    @endif
    <video muted playsinline hidden></video>
    <p id="scan-message" role="status"></p>
    <button class="primary-btn" id="scan" data-url="{{ route('staff.validate') }}">Pindai QR</button>
    <label class="secondary-btn">Pilih gambar QR<input class="sr-only" type="file" accept="image/*" id="qr-file"></label>
</div>
@endsection
