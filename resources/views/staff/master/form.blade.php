<x-modal id="editor" title="Tambah {{ $title }}" :wide="in_array($type, ['gerbong','jadwal'])">
    <form id="master-form" action="{{ route($route.'store') }}" method="post" data-title="{{ $title }}"
        data-next="{{ $nextCode }}" data-old="{{ json_encode(Arr::except(session()->getOldInput(),['_token','_method'])) }}">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <input type="hidden" name="record" value="new">
        <div class="modal-form-grid">
            <label>{{ $columns[0] }}<input id="code" disabled><small class="auto-hint">Dibuat otomatis oleh sistem</small></label>
            @if (in_array($type, ['stasiun','lokomotif']))
                <label>{{ $columns[1] }}<input name="name" required maxlength="100" placeholder="Masukkan {{ Str::lower($columns[1]) }}"></label>
                @if ($type === 'lokomotif')
                    <label>Jenis Lokomotif<select name="type">@foreach (config('booking.types') as $option)<option>{{ $option }}</option>@endforeach</select></label>
                @endif
            @elseif ($type === 'gerbong')
                <label>Nomor Gerbong<input type="number" name="number" required min="1" max="65535"></label>
                <label>Kapasitas<input type="number" name="capacity" required min="1" max="65535"></label>
                <label>Kelas Gerbong<select name="class">@foreach (config('booking.classes') as $option)<option>{{ $option }}</option>@endforeach</select></label>
            @elseif ($type === 'jadwal')
                @foreach (['origin'=>'Asal','destination'=>'Tujuan'] as $field=>$label)
                    <label>Stasiun {{ $label }}
                        <select name="{{ $field }}_station_id" required>
                            @foreach ($stations as $station)
                                <option value="{{ $station->id }}" @selected($field==='destination' && $loop->index===1)>{{ $station->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Waktu {{ $field==='origin' ? 'Berangkat' : 'Tiba' }}
                        <input name="{{ $field==='origin' ? 'departure' : 'arrival' }}" type="time" required>
                    </label>
                @endforeach
            @endif
            @if (isset($trains))
                <label>Kode Lokomotif
                    <select name="locomotive_id" required>
                        @foreach ($trains as $train)<option value="{{ $train->id }}">{{ $train->code }} · {{ $train->name }}</option>@endforeach
                    </select>
                </label>
            @endif
            @if ($type==='gerbong')
                <fieldset><legend>Fasilitas</legend>
                    <div class="facility-checks">
                        @foreach (config('booking.facilities') as $item)
                            <label><input type="checkbox" name="facilities[]" value="{{ $item }}">{{ $item }}</label>
                        @endforeach
                    </div>
                </fieldset>
            @elseif ($type === 'jadwal')
                <label>Tanggal Perjalanan<input name="date" type="date" value="{{ today()->toDateString() }}" required></label>
                <label>Harga Tiket<input name="price" type="number" min="1" required></label>
                <div>
                    <label>Pemberhentian antara
                        <select id="stop-selector">
                            <option value="">Pilih stasiun pemberhentian</option>
                            @foreach ($stations as $station)<option value="{{ $station->id }}">{{ $station->name }}</option>@endforeach
                        </select>
                    </label>
                    <div id="stops" class="mt-2 grid gap-2"></div>
                    <template id="stop-fields">
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" class="secondary-btn small"></button>
                            <details>
                                <summary class="auto-hint cursor-pointer">Atur waktu</summary>
                                <div class="flex gap-1">
                                    <label>Tiba<input type="time" data-clock="arrival"></label>
                                    <label>Berangkat<input type="time" data-clock="departure"></label>
                                </div>
                            </details>
                        </div>
                    </template>
                </div>
            @endif
        </div>
        @if ($errors->any())<p class="form-error">{{ $errors->first() }}</p>@endif
        <div class="modal-actions">
            <button class="secondary-btn" data-close type="button">Batal</button>
            <button class="primary-btn">Simpan Data</button>
        </div>
    </form>
</x-modal>
