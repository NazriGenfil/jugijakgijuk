@extends('layouts.customer')
@section('title','Tiket & Riwayat')
@section('content')
<div class="page-container">
    <x-page-header eyebrow="Perjalanan saya" title="Tiket & Riwayat" text="Akses boarding pass dan riwayat perjalananmu."/>
    <div class="filter-tabs">
        <a href="{{ route('tickets.index') }}" @class(['active'=>!$history])>Tiket aktif <span>{{ $active }}</span></a>
        <a href="{{ route('tickets.index',['tab'=>'riwayat']) }}" @class(['active'=>$history])>Riwayat perjalanan <span>{{ $past }}</span></a>
    </div>
    <div class="tickets-grid">
        @forelse ($tickets as $ticket)
            @include('tickets.card',['seat'=>$ticket->seat,'schedule'=>$ticket->seat->booking->schedule])
        @empty
            <x-empty-state :title="$history ? 'Belum ada riwayat perjalanan' : 'Belum ada tiket aktif'"
                :text="$history ? 'Tiket akan masuk ke riwayat setelah waktu tiba perjalanan lewat.' : 'Tiket akan tampil di sini setelah pembayaran diverifikasi oleh petugas.'"/>
        @endforelse
    </div>
    {{ $tickets->links() }}
</div>
@endsection
