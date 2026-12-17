@props(['name', 'size' => 20])
<svg {{ $attributes }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('train')
            <path d="M4 15V5c0-2 2-3 8-3s8 1 8 3v10a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3Z"/><path d="M4 10h16M8 6h.01M16 6h.01M8 18l-3 4M16 18l3 4M8 14h.01M16 14h.01"/>
            @break
        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>
            @break
        @case('ticket')
            <path d="M2 9a3 3 0 0 0 0 6v4h20v-4a3 3 0 0 0 0-6V5H2v4Z"/><path d="M13 5v2M13 11v2M13 17v2"/>
            @break
        @case('receipt')
            <path d="M5 3h14v19l-3-2-4 2-4-2-3 2V3Z"/><path d="M9 8h6M9 12h6M9 16h4"/>
            @break
        @case('map')
            <path d="m3 6 5-3 8 3 5-3v15l-5 3-8-3-5 3V6Z"/><path d="M8 3v15M16 6v15"/>
            @break
        @case('menu')
            <path d="M4 6h16M4 12h16M4 18h16"/>
            @break
        @case('close')
            <path d="m6 6 12 12M18 6 6 18"/>
            @break
        @case('arrow')
            <path d="m9 18 6-6-6-6"/>
            @break
        @case('clock')
            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
            @break
        @case('user')
            <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>
            @break
        @case('logout')
            <path d="M10 17l5-5-5-5M15 12H3"/><path d="M15 4h4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-4"/>
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14"/>
            @break
        @case('edit')
            <path d="m4 20 4-1 11-11-3-3L5 16l-1 4Z"/><path d="m14 7 3 3"/>
            @break
        @case('trash')
            <path d="M4 7h16M9 7V4h6v3M6 7l1 14h10l1-14M10 11v6M14 11v6"/>
            @break
        @case('check')
            <path d="m5 12 4 4L19 6"/>
            @break
        @case('seat')
            <path d="M7 12V5a3 3 0 0 1 6 0v7M5 10a2 2 0 0 0-2 2v5h14v-5a2 2 0 0 0-2-2M5 17v4M15 17v4"/>
            @break
        @case('building')
            <path d="M4 21V8l8-5 8 5v13M2 21h20M9 21v-5h6v5M8 10h.01M12 10h.01M16 10h.01"/>
            @break
        @case('engine')
            <path d="M3 16V8h13l4 5v3H3ZM6 8V5h8v3"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>
            @break
        @case('coach')
            <rect x="3" y="4" width="18" height="15" rx="3"/><path d="M3 14h18M8 4v10M16 4v10M7 19l-2 3M17 19l2 3"/>
            @break
        @case('search')
            <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>
            @break
        @case('card')
            <rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>
            @break
        @case('print')
            <path d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/>
            @break
        @case('wifi')
            <path d="M5 12a11 11 0 0 1 14 0M8 15a7 7 0 0 1 8 0M11 18a2 2 0 0 1 2 0"/><circle cx="12" cy="20" r=".5" fill="currentColor"/>
            @break
        @case('snow')
            <path d="M12 2v20M4 7l16 10M20 7 4 17M9 4l3 3 3-3M9 20l3-3 3 3"/>
            @break
        @case('tv')
            <rect x="3" y="6" width="18" height="14" rx="2"/><path d="m8 2 4 4 4-4"/>
            @break
        @case('toilet')
            <circle cx="8" cy="5" r="2"/><circle cx="16" cy="5" r="2"/><path d="M5 22v-7H3l2-7h6l2 7h-2v7M16 8v14M13 8h6"/>
            @break
    @endswitch
</svg>
