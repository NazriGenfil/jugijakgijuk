@php($isStaff = auth()->user()->isStaff())
<x-modal id="detail-{{ $booking->id }}" :title="$isStaff ? 'Detail Transaksi Pemesan' : 'Detail Transaksi'">
    <div class="detail-status">
        <x-badge :status="$booking->currentStatus()"/><strong>{{ $booking->code }}</strong>
        <span>Dibuat pada {{ $booking->created_at->translatedFormat('j M Y, H:i') }} WIB</span>
    </div>
    <div class="detail-route">
        <span class="train-icon"><x-icon name="train"/></span>
        <div><small>Rute perjalanan</small><strong>{{ $booking->schedule->routeName() }}</strong>
            <span>{{ $booking->schedule->locomotive->name }} · {{ $booking->schedule->departure_at->translatedFormat('j M Y, H:i') }}</span>
        </div>
    </div>
    <div class="detail-list">
        <p><span>Nama pemesan</span><b>{{ $booking->user->name }}</b></p>
        @foreach ($booking->seats as $seat)
            <p><span>{{ $seat->label() }}</span><b>{{ $seat->passenger_name }}</b>
                @if ($isStaff && $seat->ticket)
                    <a class="action-link" href="{{ route('tickets.download',$seat->ticket) }}">Unduh PDF</a>
                @endif
            </p>
        @endforeach
        <p><span>Metode pembayaran</span><b>{{ $booking->payment_method ?? 'Belum dipilih' }}</b></p>
        <p><span>Petugas verifikasi</span><b>{{ $booking->verifier?->name ?? '—' }}</b></p>
        @if ($booking->currentStatus() === \App\Enums\BookingStatus::Expired)
            <p>Batas waktu pembayaran telah lewat.</p>
        @endif
        <p class="detail-total"><span>Total pembayaran</span><b>@rupiah($booking->total)</b></p>
    </div>
    @if ($isStaff && $booking->currentStatus() === \App\Enums\BookingStatus::Paid)
        <form method="post" class="modal-actions" action="{{ route('staff.verify',$booking) }}">
            @csrf
            <button class="secondary-btn" type="button" data-close>Tutup</button>
            <button class="primary-btn">Verifikasi Pembayaran</button>
        </form>
    @else
        <button class="primary-btn full" type="button" data-close>Tutup Detail</button>
    @endif
</x-modal>
