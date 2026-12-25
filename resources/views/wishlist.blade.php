@extends('layouts.app')
@section('title', 'Wishlist')
@section('content')
    @if ($products->isEmpty())
        <p class="text-body-secondary">Belum ada barang tersimpan. <a href="{{ route('catalog.index') }}">Buka katalog</a> dan tekan "Simpan ke wishlist".</p>
    @else
        <div class="catalog">
            @foreach ($products as $product)
                <x-product-card :product="$product">
                    <div class="card-footer p-2 d-flex justify-content-between align-items-center position-relative" style="z-index: 2">
                        <x-status :value="$product->status" />
                        <form method="post" action="{{ route('wishlist.toggle', $product) }}">@csrf<button class="btn btn-sm btn-link" aria-label="Hapus {{ $product->name }} dari wishlist">Hapus</button></form>
                    </div>
                </x-product-card>
            @endforeach
        </div>
        <div class="mt-3">{{ $products->links() }}</div>
    @endif
@endsection
