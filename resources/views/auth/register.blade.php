@extends('layouts.guest')
@section('title', 'Buat akun baru')
@section('content')
    <form method="post" action="{{ route('register') }}" class="card">
        @csrf
        <div class="card-body d-grid gap-3">
            <fieldset>
                <legend class="form-label fs-6">Saya ingin</legend>
                @foreach (['customer' => 'Membeli barang', 'owner' => 'Menjual barang'] as $role => $label)
                    <div class="form-check form-check-inline"><input type="radio" class="form-check-input" id="role-{{ $role }}" name="role" value="{{ $role }}" @checked(old('role', 'customer') === $role)><label class="form-check-label" for="role-{{ $role }}">{{ $label }}</label></div>
                @endforeach
                @error('role')<div class="text-danger small">{{ $message }}</div>@enderror
            </fieldset>
            <div><x-input name="name" label="Nama lengkap" autocomplete="name" maxlength="100" required /></div>
            <div><x-input name="email" label="Email" type="email" autocomplete="username" required /></div>
            <div><x-input name="phone" label="Nomor telepon" type="tel" autocomplete="tel" required /></div>
            <div><x-input name="password" label="Kata sandi" type="password" autocomplete="new-password" required help="Minimal 8 karakter." /></div>
            <div><x-input name="password_confirmation" label="Ulangi kata sandi" type="password" autocomplete="new-password" required /></div>
            <button class="btn btn-primary">Daftar</button>
        </div>
    </form>
    <p class="mt-3">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
