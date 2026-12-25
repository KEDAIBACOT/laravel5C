@extends('layouts.app')
@section('title', $user->exists ? 'Ubah pengguna' : 'Tambah pengguna')
@section('content')
    <form method="post" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="card" style="max-width: 40rem">
        @csrf
        @if ($user->exists) @method('put') @endif
        <div class="card-body d-grid gap-3">
            <div><x-input name="name" label="Nama" :value="$user->name" required /></div>
            <div><x-input name="email" label="Email" type="email" :value="$user->email" required /></div>
            <div><x-input name="phone" label="Nomor telepon" type="tel" :value="$user->phone" /></div>
            <div>
                <label for="role" class="form-label">Peran</label>
                <select id="role" name="role" class="form-select">
                    @foreach (\App\Models\User::ROLES as $role)
                        <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ Format::label($role) }}</option>
                    @endforeach
                </select>
            </div>
            <div><x-input name="password" label="Kata sandi" type="password" autocomplete="new-password" :required="! $user->exists" :help="$user->exists ? 'Kosongkan jika tidak diganti.' : 'Minimal 8 karakter.'" /></div>
        </div>
        <div class="card-footer d-flex gap-2">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
