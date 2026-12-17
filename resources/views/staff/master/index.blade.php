@extends('layouts.staff')
@section('title',$title)
@section('content')
@php($route = 'staff.'.$type.'.')
<x-page-header eyebrow="Data master" :title="$title" :text="$text">
    <button class="primary-btn" data-add><x-icon name="plus" size="18"/>Tambah {{ ucfirst($type) }}</button>
</x-page-header>
<div class="data-panel">
    <div class="table-toolbar">
        <div><h2>Daftar {{ Str::lower($title) }}</h2><p>{{ $rows->total() }} data tersimpan</p></div>
        <x-table-search/>
    </div>
    <div class="table-scroll">
        <table>
            <thead><tr>@foreach ($columns as $column)<th>{{ $column }}</th>@endforeach<th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td><strong>{{ $row->code }}</strong></td>
                        @include('staff.master.row')
                    </tr>
                @empty
                    <tr><td colspan="{{ count($columns)+1 }}">Tidak ada data yang ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $rows->links() }}
@include('staff.master.form')
<x-modal id="delete" title="Hapus Data?">
    <p class="delete-copy">Data <strong id="delete-code"></strong> akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.</p>
    <form method="post" class="modal-actions">
        @csrf @method('DELETE')
        <button type="button" class="secondary-btn" data-close>Batal</button><button class="danger-btn">Hapus Data</button>
    </form>
</x-modal>
@if ($type === 'gerbong' || $type === 'jadwal')
    @foreach ($rows as $row)
        @if ($type === 'gerbong')
            <x-modal id="seats-{{ $row->id }}" title="Gerbong {{ $row->code }}">
                <p class="delete-copy">{{ $row->class }} · {{ $row->capacity }} kursi</p>
                <p class="delete-copy">Kursi dibuat otomatis berdasarkan kapasitas. Untuk mengaturnya, edit kapasitas gerbong.</p>
                <div class="seats mt-4">@foreach ($row->numbers() as $number)<span>{{ $number }}</span>@endforeach</div>
            </x-modal>
        @else
            <x-modal id="route-{{ $row->id }}" title="Pemberhentian {{ $row->code }}">
                <p class="delete-copy">{{ $row->origin->name }} → @foreach ($row->stops as $stop){{ $stop->station->name }} → @endforeach{{ $row->destination->name }}</p>
            </x-modal>
        @endif
    @endforeach
@endif
@endsection
