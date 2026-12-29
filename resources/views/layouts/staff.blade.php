@extends('layouts.base')
@section('shell')
<div class="staff-shell">
    <x-navbar/>
    @yield('banner')
    <div class="staff-body">
        <x-sidebar/>
        <main class="staff-page">@yield('content')</main>
    </div>
</div>
@endsection
