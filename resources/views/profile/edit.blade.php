@extends('layouts.app')
@section('title', 'Profil')
@section('content')
    <div class="row g-3">
        <div class="col-lg-6">
            <form method="post" action="{{ route('profile.update') }}" class="card">
                @csrf @method('put')
                <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Data diri</h2></div>
                <div class="card-body d-grid gap-3">
                    <div><x-input name="name" label="Nama" :value="$user->name" required /></div>
                    <div><x-input name="email" label="Email" type="email" :value="$user->email" required /></div>
                    <div><x-input name="phone" label="Nomor telepon" type="tel" :value="$user->phone" /></div>
                </div>
                <div class="card-footer"><button class="btn btn-primary">Simpan</button></div>
            </form>
        </div>
        <div class="col-lg-6">
            <form method="post" action="{{ route('profile.password') }}" class="card">
                @csrf @method('put')
                <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Ganti kata sandi</h2></div>
                <div class="card-body d-grid gap-3">
                    <div><x-input name="current_password" label="Kata sandi saat ini" type="password" autocomplete="current-password" required /></div>
                    <div><x-input name="password" label="Kata sandi baru" type="password" autocomplete="new-password" required help="Minimal 8 karakter." /></div>
                    <div><x-input name="password_confirmation" label="Ulangi kata sandi baru" type="password" autocomplete="new-password" required /></div>
                </div>
                <div class="card-footer"><button class="btn btn-primary">Ganti kata sandi</button></div>
            </form>
        </div>
    </div>
@endsection
