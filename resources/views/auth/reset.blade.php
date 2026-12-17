@extends('layouts.auth')
@section('title','Atur ulang password')
@section('content')
<h2>Atur ulang password</h2>
<form method="post" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ request()->route('token') }}">
    <label>Email<input type="email" name="email" value="{{ request('email') }}" required></label>
    <label>Password baru<input type="password" name="password" minlength="8" required></label>
    <label>Konfirmasi password<input type="password" name="password_confirmation" minlength="8" required></label>
    <div class="modal-actions"><button class="primary-btn full">Simpan password</button></div>
</form>
@endsection
