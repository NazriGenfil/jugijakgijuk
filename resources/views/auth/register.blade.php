@extends('layouts.auth')
@section('title','Daftar')
@section('content')
<p class="eyebrow">Buat akun baru</p>
<h2>Mulai perjalananmu</h2>
<p class="form-intro">Isi data berikut untuk membuat akun pemesan.</p>
<form action="{{ route('register') }}" method="post">
    @csrf
    <div class="form-grid">
        <label>Nama lengkap<input name="name" placeholder="Nama sesuai identitas" maxlength="100" value="{{ old('name') }}" required></label>
        <label>No. identitas<input name="identity_number" placeholder="16 digit NIK" inputmode="numeric" pattern="[0-9]{16}" value="{{ old('identity_number') }}" required></label>
    </div>
    <label>Email<input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required></label>
    <label>Password<input type="password" name="password" autocomplete="new-password" minlength="8" placeholder="Minimal 8 karakter" required></label>
    <label class="check-label terms"><input name="terms" type="checkbox" required> Saya menyetujui Syarat & Ketentuan JUGIJAKGIJUK</label>
    <button class="primary-btn full">Buat Akun <x-icon name="arrow" size="18"/></button>
    <p class="switch-copy">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</form>
@endsection
