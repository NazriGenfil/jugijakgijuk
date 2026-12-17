@extends('layouts.customer')
@section('title','Transaksi')
@section('content')
<div class="page-container">
    <x-page-header eyebrow="Transaksi saya" title="Kelola transaksi" text="Pantau status dan selesaikan pembayaran tiketmu."/>
    <div class="filter-tabs">
        @foreach (['semua','aktif','selesai','dibatalkan'] as $filter)
            <a href="{{ route('transactions.index',['filter'=>$filter]) }}" @class(['active'=>request('filter','semua')===$filter])>
                {{ ucfirst($filter) }} @if ($loop->first)<span>{{ $total }}</span>@endif
            </a>
        @endforeach
    </div>
    <div class="transaction-list" data-now="{{ now()->getTimestampMs() }}">
        @forelse ($bookings as $booking)
            @php($pending = $booking->currentStatus() === \App\Enums\BookingStatus::Pending)
            <article class="transaction-card">
                <div class="transaction-top">
                    <div><small>ID Transaksi</small><strong>{{ $booking->code }}</strong></div>
                    <x-badge :status="$booking->currentStatus()"/>
                </div>
                <div class="transaction-body">
                    <div class="route-mini">
                        <span class="train-icon"><x-icon name="train"/></span>
                        <div><small>Perjalanan</small><strong>{{ $booking->schedule->routeName() }}</strong>
                        <span>{{ $booking->schedule->departure_at->translatedFormat('j M Y') }} · {{ $booking->seats->map->label()->join(', ') }}</span></div>
                    </div>
                    <div><small>Total pembayaran</small><strong class="total-price">@rupiah($booking->total)</strong></div>
                    @if ($pending)
                        <div class="countdown"><x-icon name="clock" size="17"/><div><small>Batas pembayaran</small>
                            <strong data-expires="{{ $booking->expires_at->getTimestampMs() }}">{{ $booking->expires_at->format('H:i') }} WIB</strong>
                        </div></div>
                    @endif
                </div>
                <div class="transaction-actions">
                    <button class="secondary-btn" data-open="detail-{{ $booking->id }}">Lihat detail</button>
                    @if ($pending)
                        <button class="danger-btn" data-open="cancel-{{ $booking->id }}">Batalkan</button>
                        <button class="primary-btn" data-open="pay-{{ $booking->id }}">Bayar sekarang</button>
                    @endif
                </div>
            </article>
            @include('transactions.detail')
            @if ($pending)
                @include('transactions.payment')
            @endif
        @empty
            <x-empty-state title="Tidak ada transaksi" text="Transaksi dengan status ini akan muncul di sini."/>
        @endforelse
    </div>
    {{ $bookings->links() }}
</div>
@endsection
