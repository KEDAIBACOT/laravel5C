@extends('layouts.app')
@section('title', 'Kategori')
@section('actions')
    <a href="{{ route('categories.create') }}" class="btn btn-primary">Tambah kategori</a>
@endsection
@section('content')
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Nama</th><th>Slug</th><th class="num">Jumlah barang</th><th></th></tr></thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td class="num">{{ $category->products_count }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary" aria-label="Ubah {{ $category->name }}">Ubah</a>
                                <x-confirm :id="'hapus-'.$category->id" :action="route('categories.destroy', $category)" method="delete" label="Hapus" title="Hapus kategori {{ $category->name }}?" button="btn-sm btn-outline-danger">Kategori yang masih memuat barang tidak dapat dihapus.</x-confirm>
                            </td>
                        </tr>
                    @empty
                        <x-empty colspan="4">Belum ada kategori.</x-empty>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
