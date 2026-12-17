<aside class="panel summary-card">
    <p class="eyebrow">Ringkasan perjalanan</p>
    <h3>{{ $schedule->origin->name }} <x-icon name="arrow" size="17"/> {{ $schedule->destination->name }}</h3>
    <div class="summary-detail">
        <span><x-icon name="calendar" size="17"/>{{ $schedule->departure_at->translatedFormat('j M Y') }}</span>
        <span><x-icon name="clock" size="17"/>{{ $schedule->departure_at->format('H:i') }}–{{ $schedule->arrival_at->format('H:i') }}</span>
        <span><x-icon name="seat" size="17"/><span data-selected></span></span>
    </div>
    <hr>
    <div class="price-row"><span>Harga tiket</span><span><b data-count></b> × @rupiah($schedule->price)</span></div>
    <div class="price-row total"><span>Total</span><strong data-total></strong></div>
    <button type="button" disabled class="primary-btn full" data-next-step data-step="2">Isi data penumpang <x-icon name="arrow" size="18"/></button>
    <div data-step="3" hidden>
        <button class="primary-btn full">Buat pesanan <x-icon name="check" size="18"/></button>
        <p class="secure-note">Dengan melanjutkan, kamu menyetujui ketentuan pemesanan.</p>
    </div>
</aside>
