@extends('layouts.shop')
@section('title', $seller->name)
@section('content')
    <h1 class="fs-3 mb-1">{{ $seller->name }}</h1>
    <p class="text-body-secondary">Bergabung {{ Format::date($seller->created_at) }} · {{ $soldCount }} barang terjual @if ($rating) · <x-stars :rating="$rating" /> {{ number_format($rating, 1, ',') }} @endif</p>
    <h2 class="fs-5 mt-4 mb-3">Barang yang dijual</h2>
    @if ($products->isEmpty())
        <p class="text-body-secondary">Tidak ada barang yang sedang dijual.</p>
    @else
        <div class="catalog">@foreach ($products as $product)<x-product-card :product="$product" />@endforeach</div>
        <div class="mt-3">{{ $products->links() }}</div>
    @endif
    <h2 class="fs-5 mt-5 mb-3">Ulasan pembeli</h2>
    @forelse ($reviews as $review)
        <div class="border-bottom py-2">
            <x-stars :rating="$review->rating" /> {{ $review->reviewer->name }} <span class="text-body-secondary">· {{ $review->transaction->product->name }} · {{ Format::date($review->created_at) }}</span>
            <div>{{ $review->comment }}</div>
        </div>
    @empty
        <p class="text-body-secondary">Belum ada ulasan.</p>
    @endforelse
@endsection
