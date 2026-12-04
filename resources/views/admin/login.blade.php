@extends('layouts.admin')
@section('title', 'Login Pemilik')

@section('content')
<div class="login-kartu">
    <h1>Kedai Bang Nadi</h1>
    <p class="muted">Login Pemilik</p>

    <form method="POST" action="{{ route('admin.login.proses') }}">
        @csrf
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username" maxlength="30" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password" required>

        <button type="submit" class="btn btn-hijau btn-penuh">Masuk</button>
    </form>
</div>
@endsection
