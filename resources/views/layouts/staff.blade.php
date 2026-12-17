@extends('layouts.base')
@section('shell')
<div class="staff-shell">
    <header class="staff-mobile-head">
        <x-brand/>
        <button class="icon-btn" aria-label="Menu" data-menu="staff-nav"><x-icon name="menu"/></button>
    </header>
    <x-sidebar/>
    <main class="staff-main"><div class="staff-page">@yield('content')</div></main>
</div>
@endsection
