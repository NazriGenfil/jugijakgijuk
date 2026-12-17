@extends('layouts.base')
@section('shell')
<div class="app-shell">
    <x-navbar/>
    <main>@yield('content')</main>
</div>
@endsection
