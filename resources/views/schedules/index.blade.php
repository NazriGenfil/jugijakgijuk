@extends('layouts.customer')
@section('title','Jadwal')
@section('content')
<div class="page-container">
    @include('schedules.carousel')
    <section class="welcome">
        <div><p class="eyebrow">Halo, {{ Str::before(auth()->user()?->name ?? 'Guest',' ') }}</p>
            <h1>Mau pergi ke mana?</h1><p>Temukan jadwal terbaik untuk perjalanan berikutnya.</p>
        </div>
        <div class="welcome-train"><x-icon name="train" size="74"/></div>
    </section>
    <form class="search-card" id="journey-search" method="get" action="{{ route('schedules.index') }}#journey-search">
        @foreach (['asal'=>'building','tujuan'=>'map'] as $field=>$icon)
            @if (!$loop->first)<button type="button" class="swap" aria-label="Tukar stasiun">⇄</button>@endif
            <label><span>Stasiun {{ $field }}</span>
                <div class="select-wrap"><x-icon :name="$icon" size="19"/>
                    <select name="{{ $field }}">
                        <option value="">Semua {{ ucfirst($field) }}</option>
                        @foreach ($stations as $station)
                            <option value="{{ $station->id }}" @selected(request($field)==$station->id)>{{ $station->name }}</option>
                        @endforeach
                    </select>
                </div>
            </label>
        @endforeach
        <label><span>Tanggal pergi</span><div class="select-wrap"><x-icon name="calendar" size="19"/>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}"></div></label>
        <button class="primary-btn search-btn"><x-icon name="search" size="18"/>Cari Jadwal</button>
    </form>
    <div class="section-title">
        <div><h2>Jadwal tersedia</h2><p>{{ $schedules->total() }} perjalanan ditemukan</p></div>
        <span>Urutan keberangkatan</span>
    </div>
    <div class="schedule-list">
        @forelse ($schedules as $schedule)
            <article class="schedule-card">
                <div class="train-id">
                    <div class="train-icon"><x-icon name="train"/></div>
                    <div><strong>{{ $schedule->locomotive->name }}</strong><span><i></i>{{ $schedule->locomotive->code }}</span></div>
                </div>
                <div class="journey">
                    <div><strong>{{ $schedule->departure_at->format('H:i') }}</strong><span>{{ $schedule->origin->name }}</span><small>{{ $schedule->departure_at->translatedFormat('j M Y') }}</small></div>
                    <div class="journey-line">
                        <span>{{ $schedule->duration() }}</span><i></i><x-icon name="train" size="16"/><i></i>
                        <button data-open="stops-{{ $schedule->id }}">Lihat {{ $schedule->stops->count()+2 }} pemberhentian</button>
                    </div>
                    <div class="align-right"><strong>{{ $schedule->arrival_at->format('H:i') }}</strong><span>{{ $schedule->destination->name }}</span><small>{{ $schedule->arrival_at->translatedFormat('j M Y') }}</small></div>
                </div>
                <div class="schedule-price">
                    <small>Mulai dari</small><strong>@rupiah($schedule->price)</strong><span>/ orang</span>
                    @include('schedules.book',['label'=>'Pesan'])
                </div>
            </article>
            @include('schedules.stops')
            @guest
                <x-modal id="auth-{{ $schedule->id }}" title="Masuk untuk memesan tiket">
                    <p class="delete-copy">Untuk memesan perjalanan <strong>{{ $schedule->routeName() }}</strong>, masuk ke akun pemesan atau daftar akun baru. Jadwal pilihanmu akan tetap tersimpan.</p>
                    <div class="modal-actions">
                        <button class="secondary-btn" data-close>Nanti</button>
                        <a class="secondary-btn" href="{{ route('register',['jadwal'=>$schedule->id]) }}">Daftar</a>
                        <a class="primary-btn" href="{{ route('login',['jadwal'=>$schedule->id]) }}">Masuk</a>
                    </div>
                </x-modal>
            @endguest
        @empty
            <x-empty-state title="Belum ada jadwal" text="Tidak ada keberangkatan yang tersedia. Coba ubah stasiun atau tanggal pencarian."/>
        @endforelse
    </div>
    {{ $schedules->fragment('journey-search')->links() }}
</div>
@endsection
