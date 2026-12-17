@extends('layouts.auth')
@section('title','Masuk')
@section('content')
<p class="eyebrow">Selamat datang kembali</p>
<h2>Masuk ke akunmu</h2>
<p class="form-intro">Masukkan detail akun untuk melanjutkan perjalanan.</p>
<div class="role-toggle">
    @foreach (['pemesan'=>'user','petugas'=>'building','guest'=>'search'] as $key=>$icon)
        <button type="button" data-role="{{ $key }}"><x-icon :name="$icon" size="17"/>{{ ucfirst($key) }}</button>
    @endforeach
</div>
<div id="guest-access" hidden>
    <div class="guest-access-note">
        <strong>Lihat jadwal tanpa akun</strong>
        <span>Guest hanya dapat melihat jadwal dan detail pemberhentian. Pemesanan dan transaksi tidak tersedia.</span>
    </div>
    <a href="{{ route('schedules.index') }}" class="primary-btn full">Lanjut sebagai Guest <x-icon name="arrow" size="18"/></a>
</div>
<form id="login-form" action="{{ route('login.store') }}" method="post">
    @csrf
    <input type="hidden" name="role" value="{{ old('role', str_contains(session('url.intended',''), '/petugas/') ? 'petugas' : 'pemesan') === 'petugas' ? 'petugas' : 'pemesan' }}">
    <label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></label>
    <label>Password
        <div class="input-action">
            <input type="password" name="password" autocomplete="current-password" required>
            <button type="button" data-password>Lihat</button>
        </div>
    </label>
    <div class="form-options">
        <label class="check-label"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
        <button type="button" data-open="forgot">Lupa password?</button>
    </div>
    <button class="primary-btn full">Masuk <x-icon name="arrow" size="18"/></button>
    <p class="switch-copy">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
</form>
<x-modal id="forgot" title="Lupa password?">
    <form method="post" action="{{ route('password.email') }}">
        @csrf
        <label>Email<input type="email" name="email" required></label>
        <div class="modal-actions"><button class="primary-btn">Kirim tautan reset</button></div>
    </form>
</x-modal>
@endsection
