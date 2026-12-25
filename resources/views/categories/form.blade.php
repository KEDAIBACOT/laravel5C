@extends('layouts.app')
@section('title', $category->exists ? 'Ubah kategori' : 'Tambah kategori')
@section('content')
    <form method="post" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}" class="card" style="max-width: 32rem">
        @csrf
        @if ($category->exists) @method('put') @endif
        <div class="card-body"><x-input name="name" label="Nama kategori" :value="$category->name" maxlength="60" required help="Slug dibuat otomatis dari nama." /></div>
        <div class="card-footer d-flex gap-2">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
