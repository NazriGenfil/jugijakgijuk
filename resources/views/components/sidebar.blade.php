@php
    $user = auth()->user();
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
    <x-brand class="brand-light"/>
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
    <div class="sidebar-profile">
        <span class="avatar">{{ $user->initials() }}</span>
        <div><strong>{{ $user->name }}</strong><small>{{ sprintf('PTG%03d', $user->id) }} · Petugas</small></div>
        <form action="{{ route('logout') }}" method="post">@csrf<button title="Keluar"><x-icon name="logout" size="18"/></button></form>
    </div>
</aside>
