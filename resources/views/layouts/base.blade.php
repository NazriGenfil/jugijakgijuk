<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Tiket kereta') · JUGIJAKGIJUK</title>
    <link rel="icon" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @yield('shell')
    @if (session('success') || $errors->any())
        <div class="toast {{ $errors->any() ? 'error' : '' }}" role="alert">
            <span><x-icon :name="$errors->any() ? 'close' : 'check'" size="16"/></span>
            {{ $errors->first() ?: session('success') }}
        </div>
    @endif
</body>
</html>
