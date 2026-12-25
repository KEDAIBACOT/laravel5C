@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Nama</th><th>Slug</th><th class="num">Jumlah barang</th></tr></thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td class="num">{{ $category->products_count }}</td>
                        </tr>
                    @empty
                        <x-empty colspan="3">Belum ada kategori.</x-empty>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
