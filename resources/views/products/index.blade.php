@extends('layouts.app')
@section('title', 'Barang')
@section('actions')
    @can('create', \App\Models\Product::class)
        <a href="{{ route('products.create') }}" class="btn btn-primary">Tambah barang</a>
    @endcan
@endsection
@section('content')
    <x-filter placeholder="Cari nama barang" :statuses="\App\Models\Product::STATUSES">
        <div class="col-sm-4 col-lg-3">
            <select name="category" class="form-select" aria-label="Kategori">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
    </x-filter>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Barang</th><th>Penjual</th><th>Kondisi</th><th>Status</th><th class="num">Harga</th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <x-product-photo :product="$product" size="thumb" />
                                    <div>
                                        <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                                        <div class="small text-body-secondary">{{ $product->category->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->owner->name }}</td>
                            <td>{{ Format::label($product->condition) }}</td>
                            <td><x-status :value="$product->status" /> @if ($product->isHidden())<span class="badge text-bg-danger">Disembunyikan</span>@endif</td>
                            <td class="num">{{ Format::rupiah($product->price) }}</td>
                        </tr>
                    @empty
                        <x-empty colspan="5">Tidak ada barang yang cocok.</x-empty>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $products->links() }}</div>
@endsection
