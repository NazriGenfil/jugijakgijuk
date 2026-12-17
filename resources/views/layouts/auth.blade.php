@extends('layouts.base')
@section('shell')
<main class="auth-page">
    @include('auth.visual')
    <section class="auth-form-wrap">
        <x-brand class="mobile-brand"/>
        <div class="auth-form">@yield('content')</div>
    </section>
</main>
@endsection
