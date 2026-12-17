@php($user = auth()->user())
<header class="topnav">
    <a href="{{ route('schedules.index') }}"><x-brand/></a>
    <nav id="customer-nav" class="nav-links">
        <a href="{{ route('schedules.index') }}" @class(['active'=>request()->routeIs('schedules.*')])><x-icon name="calendar" size="18"/>Jadwal</a>
        @auth
            <a href="{{ route('transactions.index') }}" @class(['active'=>request()->routeIs('transactions.*')])><x-icon name="receipt" size="18"/>Transaksi</a>
            <a href="{{ route('tickets.index') }}" @class(['active'=>request()->routeIs('tickets.*')])><x-icon name="ticket" size="18"/>Tiket & Riwayat</a>
        @endauth
    </nav>
    <div class="nav-account">
        <span class="avatar">{{ $user?->initials() ?? 'GS' }}</span>
        <div><strong>{{ $user?->name ?? 'Pengunjung' }}</strong><small>{{ $user ? 'Pemesan' : 'Guest' }}</small></div>
        <form action="{{ route('logout') }}" method="post">@csrf<button class="icon-btn" title="Keluar"><x-icon name="logout" size="18"/></button></form>
    </div>
    <button class="mobile-menu" aria-label="Menu" data-menu="customer-nav"><x-icon name="menu"/></button>
</header>
