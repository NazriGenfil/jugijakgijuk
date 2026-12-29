@php
    $groups = [
        'LAYANAN' => [
            ['transactions','receipt','Layani Transaksi'],
            ['validate','ticket','Validasi Tiket'],
        ],
        'DATA MASTER' => [
            ['stasiun.index','building','Stasiun'],
            ['lokomotif.index','engine','Lokomotif'],
            ['gerbong.index','coach','Gerbong & Kursi'],
            ['jadwal.index','calendar','Jadwal & Pemberhentian'],
        ],
    ];
@endphp
<aside class="sidebar" id="staff-nav">
    <div class="staff-label">Panel Petugas</div>
    <nav>
        @foreach ($groups as $title => $items)
            <small>{{ $title }}</small>
            @foreach ($items as [$route,$icon,$name])
                <a href="{{ route('staff.'.$route) }}" @class(['active'=>request()->routeIs('staff.'.$route)])>
                    <x-icon :name="$icon" size="19"/>{{ $name }}
                </a>
            @endforeach
        @endforeach
    </nav>
</aside>
