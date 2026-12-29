@php
    $user = auth()->user();
    $staff = $user?->isStaff();
    $menu = $staff ? 'staff-nav' : 'customer-nav';
@endphp
<header class="topnav">
    <a href="{{ route($staff ? 'staff.transactions' : 'schedules.index') }}"><x-brand/></a>
    @unless ($staff)
        <nav id="customer-nav" class="nav-links" aria-label="Menu utama">
            <a href="{{ route('schedules.index') }}" @class(['active'=>request()->routeIs('schedules.*')])><x-icon name="calendar" size="18"/>Jadwal</a>
            @auth
                <a href="{{ route('transactions.index') }}" @class(['active'=>request()->routeIs('transactions.*')])><x-icon name="receipt" size="18"/>Transaksi</a>
                <a href="{{ route('tickets.index') }}" @class(['active'=>request()->routeIs('tickets.*')])><x-icon name="ticket" size="18"/>Tiket & Riwayat</a>
            @endauth
        </nav>
    @endunless
    <div class="nav-account">
        <span class="avatar" title="{{ $user?->name ?? 'Pengunjung' }}">{{ $user?->initials() ?? 'GS' }}</span>
        <div>
            <strong>{{ $user?->name ?? 'Pengunjung' }}</strong>
            <small>{{ $staff ? sprintf('PTG%03d · Petugas', $user->id) : ($user ? 'Pemesan' : 'Guest') }}</small>
        </div>
        <form action="{{ route('logout') }}" method="post">@csrf<button class="icon-btn" aria-label="Keluar" title="Keluar"><x-icon name="logout" size="18"/></button></form>
        <button class="mobile-menu" aria-label="Menu" aria-controls="{{ $menu }}" aria-expanded="false" data-menu="{{ $menu }}"><x-icon name="menu"/></button>
    </div>
</header>
