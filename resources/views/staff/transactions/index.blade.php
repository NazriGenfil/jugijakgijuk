@extends('layouts.staff')
@section('title','Layani Transaksi')
@section('banner')
<x-carousel/>
@endsection
@section('content')
<x-page-header eyebrow="Layanan petugas" title="Layani Transaksi" text="Verifikasi pembayaran dan terbitkan tiket penumpang.">
    <div class="date-chip"><x-icon name="calendar" size="17"/>{{ now()->translatedFormat('j F Y') }}</div>
</x-page-header>
<div class="stats">
    @foreach ([['orange','clock','Perlu diverifikasi',$pending],['green','check','Terverifikasi hari ini',$verified],['blue','ticket','Tiket diterbitkan',$issued]] as [$color,$icon,$label,$value])
        <div><span class="stat-icon {{ $color }}"><x-icon :name="$icon"/></span><p><small>{{ $label }}</small><strong>{{ $value }}</strong></p></div>
    @endforeach
</div>
<div class="data-panel" id="daftar-transaksi">
    <div class="table-toolbar">
        <div><h2>Daftar transaksi</h2><p>Transaksi terbaru dari seluruh pemesan</p></div>
        <x-table-search placeholder="Cari ID atau nama..."/>
    </div>
    <div class="table-scroll">
        <table>
            <thead><tr><th>ID Transaksi</th><th>Pemesan</th><th>Perjalanan</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td><strong>{{ $booking->code }}</strong><small>{{ $booking->created_at->translatedFormat('j M Y, H:i') }}</small></td>
                        <td><strong>{{ $booking->user->name }}</strong><small>{{ sprintf('PMS%03d',$booking->user_id) }}</small></td>
                        <td><strong>{{ $booking->schedule->routeName() }}</strong><small>{{ $booking->seats->map->label()->join(', ') }}</small></td>
                        <td><strong>@rupiah($booking->total)</strong></td>
                        <td><x-badge :status="$booking->currentStatus()"/></td>
                        <td><div class="service-actions">
                            <button class="action-link muted" data-open="detail-{{ $booking->id }}">Lihat detail</button>
                            @if ($booking->currentStatus() === \App\Enums\BookingStatus::Paid)
                                <form action="{{ route('staff.verify',$booking) }}" method="post">@csrf<button class="action-link">Verifikasi</button></form>
                            @elseif ($booking->currentStatus() === \App\Enums\BookingStatus::Verified)
                                <button class="secondary-btn small" data-open="detail-{{ $booking->id }}"><x-icon name="print" size="15"/>Unduh Tiket</button>
                            @endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty-state title="Belum ada transaksi" text="Transaksi yang masuk akan ditampilkan di sini."/></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $bookings->links() }}
@foreach ($bookings as $booking)
    @include('transactions.detail')
@endforeach
@endsection
