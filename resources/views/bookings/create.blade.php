@extends('layouts.customer')
@section('title','Pemesanan tiket')
@section('content')
<form class="page-container booking-page" id="booking-form" method="post" action="{{ route('bookings.store') }}"
      data-price="{{ $schedule->price }}" data-limit="{{ config('booking.max_seats') }}">
    @csrf
    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
    <input type="hidden" name="coach_id" value="{{ old('coach_id', $schedule->locomotive->coaches->first()->id) }}">
    <button type="button" class="back-link" data-back data-url="{{ route('schedules.index') }}">← Kembali</button>
    <x-page-header eyebrow="Pemesanan tiket" title="Lengkapi perjalananmu" text="Ikuti langkah berikut untuk menyelesaikan pesanan."/>
    <div class="stepper">
        @foreach (['Pilih Jadwal','Pilih Gerbong & Kursi','Data Penumpang'] as $label)
            <div class="step"><span>{{ $loop->iteration }}</span><b>{{ $label }}</b>@if (!$loop->last)<i></i>@endif</div>
        @endforeach
    </div>
    <div class="panel" data-step="1" hidden>
        <h2>Pilih jadwal keberangkatan</h2>
        @foreach ($choices as $choice)
            <a @class(['select-schedule','selected'=>$schedule->is($choice)]) href="{{ route('bookings.create',$choice) }}">
                <span class="radio"></span>
                <div><b>{{ $choice->routeName() }}</b><small>{{ $choice->departure_at->translatedFormat('j M Y · H:i') }}–{{ $choice->arrival_at->format('H:i') }}</small></div>
                <strong>@rupiah($choice->price)</strong>
            </a>
        @endforeach
        {{ $choices->links() }}
        <div class="panel-actions"><button type="button" class="primary-btn" data-next-step>Lanjut pilih kursi <x-icon name="arrow" size="18"/></button></div>
    </div>
    <div class="booking-grid">
        @include('bookings.seats')
        @include('bookings.passengers')
        @include('bookings.summary')
    </div>
</form>
@endsection
