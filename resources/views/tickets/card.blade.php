<article @class(['boarding-pass','history-ticket'=>$history])>
    <div class="ticket-accent"></div>
    <div class="ticket-main">
        <div class="ticket-brand">
            <span class="brand-mark"><x-icon name="train"/></span><b>JUGIJAKGIJUK</b>
            @if ($history)
                <span class="journey-done"><x-icon name="check" size="13"/>Perjalanan selesai</span>
            @else
                <x-badge :status="$seat->booking->status"/>
            @endif
        </div>
        <p>BOARDING PASS · E-TICKET</p>
        <div class="ticket-route">
            <div><strong>{{ Str::upper(Str::substr($schedule->origin->name,0,3)) }}</strong><span>{{ $schedule->origin->name }}</span><small>{{ $schedule->departure_at->format('H:i') }}</small></div>
            <div><span>{{ $schedule->locomotive->name }}</span><i></i><x-icon name="train"/><i></i><small>Durasi {{ $schedule->duration() }}</small></div>
            <div><strong>{{ Str::upper(Str::substr($schedule->destination->name,0,3)) }}</strong><span>{{ $schedule->destination->name }}</span><small>{{ $schedule->arrival_at->format('H:i') }} {{ $schedule->arrival_at->isSameDay($schedule->departure_at) ? '' : '(+1 hari)' }}</small></div>
        </div>
        <div class="ticket-details">
            <span><small>Penumpang</small><b>{{ $seat->passenger_name }}</b></span>
            <span><small>Tanggal</small><b>{{ $schedule->departure_at->translatedFormat('j M Y') }}</b></span>
            <span><small>Gerbong / Kursi</small><b>{{ $seat->label() }}</b></span>
        </div>
    </div>
    <div class="ticket-stub">
        <img width="123" height="123" alt="QR tiket {{ $ticket->code }}" src="{{ $ticket->qrImage() }}">
        <strong>{{ $ticket->code }}</strong>
        <small>{{ $history ? 'Perjalanan telah selesai' : 'Tunjukkan saat boarding' }}</small>
        <a class="secondary-btn" href="{{ route('tickets.download',$ticket) }}"><x-icon name="print" size="16"/>Unduh Tiket</a>
    </div>
</article>
