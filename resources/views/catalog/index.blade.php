@extends('layouts.shop')
@section('title', 'Katalog barang bekas')
@section('content')
    <h1 class="fs-3 mb-1">Barang bekas, harga bisa ditawar</h1>
    <p class="text-body-secondary">Pilih barang, ajukan harga Anda, lalu tunggu jawaban penjual.</p>
    <form method="get" class="row g-2 mb-3">
        <div class="col-12 col-lg-4"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari barang" aria-label="Cari barang"></div>
        <div class="col-6 col-lg-2">
            <select name="category" class="form-select" aria-label="Kategori">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)<option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }} ({{ $category->products_count }})</option>@endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <select name="condition" class="form-select" aria-label="Kondisi">
                <option value="">Semua kondisi</option>
                @foreach (\App\Models\Product::CONDITIONS as $condition)<option value="{{ $condition }}" @selected(request('condition') === $condition)>{{ Format::label($condition) }}</option>@endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2"><input type="number" name="min" min="0" value="{{ request('min') }}" class="form-control" placeholder="Harga minimal" aria-label="Harga minimal"></div>
        <div class="col-6 col-lg-2"><input type="number" name="max" min="0" value="{{ request('max') }}" class="form-control" placeholder="Harga maksimal" aria-label="Harga maksimal"></div>
        <div class="col-6 col-lg-2">
            <select name="sort" class="form-select" aria-label="Urutkan">
                @foreach ($sorts as $value => $label)<option value="{{ $value }}" @selected(request('sort') === $value)>{{ $label }}</option>@endforeach
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-primary">Cari</button></div>
        @if (array_filter(request()->except('page')))<div class="col-auto"><a href="{{ route('catalog.index') }}" class="btn btn-link">Hapus filter</a></div>@endif
    </form>
    @if ($products->isEmpty())
        <p class="text-body-secondary py-5 text-center">Tidak ada barang yang cocok. Coba kata kunci atau rentang harga lain.</p>
    @else
        <div class="catalog">@foreach ($products as $product)<x-product-card :product="$product" />@endforeach</div>
        <div class="mt-4">{{ $products->links() }}</div>
    @endif
@endsection
