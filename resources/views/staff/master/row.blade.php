@switch($type)
    @case('stasiun')
        @php $values = $row->only('name'); @endphp
        <td>{{ $row->name }}</td>
        @break
    @case('lokomotif')
        @php $values = $row->only('name','type'); @endphp
        <td>{{ $row->name }}</td><td>{{ $row->type }}</td>
        @break
    @case('gerbong')
        @php $values = $row->only('number','capacity','class','locomotive_id','facilities'); @endphp
        <td>{{ $row->number }}</td><td>{{ $row->capacity }}</td><td>{{ $row->class }}</td>
        <td>{{ $row->locomotive->code }}</td><td>{{ implode(', ',$row->facilities) ?: '—' }}</td>
        @break
    @case('jadwal')
        @php
            $values = $row->only('origin_station_id','destination_station_id','locomotive_id','price') + [
                'date'=>$row->departure_at->toDateString(),
                'departure'=>$row->departure_at->format('H:i'),
                'arrival'=>$row->arrival_at->format('H:i'),
                'stops'=>$row->stops->pluck('station_id'),
                'stop_times'=>$row->stops->mapWithKeys(fn($stop) => [$stop->station_id => [
                    'arrival'=>$stop->arrival_at?->format('H:i'),'departure'=>$stop->departure_at?->format('H:i'),
                ]]),
            ];
        @endphp
        <td>{{ $row->origin->name }}</td><td>{{ $values['departure'] }}</td>
        <td>{{ $row->destination->name }}</td><td>{{ $values['arrival'] }} {{ $row->arrival_at->isSameDay($row->departure_at) ? '' : '(+1)' }}</td>
        <td>{{ $row->locomotive->code }}</td><td>{{ $row->departure_at->translatedFormat('j M Y') }}</td>
        <td>@rupiah($row->price)</td><td>{{ $row->stops->pluck('station.name')->join(', ') ?: '—' }}</td>
        @break
@endswitch
<td>
    <div class="row-actions">
        <button title="Edit" data-edit="{{ json_encode($values) }}" data-id="{{ $row->id }}" data-code="{{ $row->code }}" data-url="{{ route($route.'update',$row->id) }}"><x-icon name="edit" size="17"/></button>
        @if ($type === 'gerbong')
            <button title="Kelola kursi" data-open="seats-{{ $row->id }}"><x-icon name="seat" size="17"/></button>
        @elseif ($type === 'jadwal')
            <button title="Pemberhentian" data-open="route-{{ $row->id }}"><x-icon name="map" size="17"/></button>
        @endif
        <button title="Hapus" class="danger" data-delete="{{ route($route.'destroy',$row->id) }}" data-code="{{ $row->code }}"><x-icon name="trash" size="17"/></button>
    </div>
</td>
