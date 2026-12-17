<dialog class="drawer" id="stops-{{ $schedule->id }}" aria-label="Pemberhentian">
    <div class="drawer-head">
        <div><p class="eyebrow">Detail perjalanan</p><h2>Pemberhentian</h2></div>
        <button class="icon-btn" data-close aria-label="Tutup"><x-icon name="close"/></button>
    </div>
    <div class="drawer-route">{{ $schedule->origin->name }} <x-icon name="arrow"/> {{ $schedule->destination->name }}</div>
    <div class="timeline">
        @php
            $stops = [[$schedule->origin->name,$schedule->departure_at,'Berangkat']];
            foreach ($schedule->stops as $stop) {
                $label = $stop->departure_at ? 'Berangkat '.$stop->departure_at->format('H:i') : 'Pemberhentian '.($stop->position + 1);
                $stops[] = [$stop->station->name,$stop->arrival_at ?? $stop->departure_at,$label];
            }
            $stops[] = [$schedule->destination->name,$schedule->arrival_at,'Tiba tujuan'];
        @endphp
        @foreach ($stops as [$name,$time,$info])
            <div class="timeline-row">
                <div class="time">{{ $time?->format('H:i') ?? '—' }}</div>
                <div @class(['timeline-dot','major'=>$loop->first || $loop->last])><i></i></div>
                <div><strong>{{ $name }}</strong><span>{{ $info }}</span></div>
            </div>
        @endforeach
    </div>
    <div class="drawer-summary"><span>Durasi perjalanan</span><strong>{{ $schedule->duration() }}</strong></div>
    @include('schedules.book',['label'=>auth()->guest() ? 'Masuk atau daftar untuk pesan' : 'Pilih jadwal ini'])
</dialog>
