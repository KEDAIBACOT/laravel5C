@extends('layouts.guest')
@section('title', 'Masuk ke akun Anda')
@section('content')
    <form method="post" action="{{ route('login') }}" class="card">
        @csrf
        <div class="card-body d-grid gap-3">
            <div><x-input name="email" label="Email" type="email" autocomplete="username" required autofocus /></div>
            <div><x-input name="password" label="Kata sandi" type="password" autocomplete="current-password" required /></div>
            <div class="form-check"><input type="checkbox" class="form-check-input" id="remember" name="remember" value="1"><label class="form-check-label" for="remember">Ingat saya</label></div>
            <button class="btn btn-primary">Masuk</button>
        </div>
    </form>
    <p class="mt-3">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
@endsection
