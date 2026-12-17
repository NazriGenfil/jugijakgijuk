<x-modal id="cancel-{{ $booking->id }}" title="Batalkan Transaksi?">
    <div class="payment-total"><span>{{ $booking->code }}</span><strong>{{ $booking->schedule->routeName() }}</strong><small>@rupiah($booking->total)</small></div>
    <p class="delete-copy">Kursi akan dilepas dan pesanan ini bisa dilihat di tab Dibatalkan. Pembatalan tidak bisa dipulihkan.</p>
    <form class="modal-actions" method="post" action="{{ route('transactions.cancel',$booking) }}">
        @csrf @method('PATCH')
        <button class="secondary-btn" type="button" data-close>Kembali</button>
        <button class="danger-btn">Ya, batalkan pesanan</button>
    </form>
</x-modal>
<x-modal id="pay-{{ $booking->id }}" title="Bayar Transaksi">
    <div class="payment-total"><span>Total pembayaran</span><strong>@rupiah($booking->total)</strong><small>{{ $booking->code }}</small></div>
    <form method="post" action="{{ route('transactions.pay',$booking) }}">
        @csrf
        <p class="field-title">Pilih metode pembayaran</p>
        <div class="payment-methods">
            @foreach (config('booking.methods') as $method)
                <label><span><x-icon name="card"/><b>{{ $method }}</b></span>
                    <input type="radio" name="method" value="{{ $method }}" @checked($loop->first)>
                </label>
            @endforeach
        </div>
        <button class="primary-btn full">Bayar @rupiah($booking->total)</button>
        <p class="secure-note">Simulasi pembayaran · Tidak ada dana yang ditagihkan.</p>
    </form>
</x-modal>
