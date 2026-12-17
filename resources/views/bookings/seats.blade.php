<section class="panel" data-step="2">
    <div class="panel-heading">
        <div><p class="eyebrow">Gerbong tersedia</p><h2>Pilih gerbong</h2></div>
        <span class="seat-count" aria-live="polite"></span>
    </div>
    <div class="coach-tabs">
        @foreach ($schedule->locomotive->coaches as $coach)
            <button type="button" data-coach="{{ $coach->id }}" data-code="{{ $coach->code }}">
                <x-icon name="coach"/><span><b>Gerbong {{ $coach->number }}</b><small>{{ $coach->class }} · {{ $coach->capacity }} kursi</small></span>
            </button>
        @endforeach
    </div>
    @foreach ($schedule->locomotive->coaches as $coach)
        <div data-map="{{ $coach->id }}" hidden>
            <div class="amenities">
                @foreach ($coach->facilities as $item)
                    <span><x-icon :name="$item === 'AC' ? 'snow' : strtolower($item)" size="16"/>{{ $item }}</span>
                @endforeach
            </div>
            <div class="seat-legend">
                <span><i></i>Tersedia</span><span><i class="chosen"></i>Dipilih</span><span><i class="booked"></i>Terisi</span>
            </div>
            <div class="coach-map">
                <div class="coach-front"><x-icon name="train"/>Depan kereta</div>
                <div class="seats">
                    @foreach ($coach->numbers() as $seat)
                        <button type="button" data-seat="{{ $seat }}" @disabled(in_array($seat,$taken[$coach->id] ?? []))>
                            <x-icon name="seat" size="17"/><span>{{ $seat }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
</section>
