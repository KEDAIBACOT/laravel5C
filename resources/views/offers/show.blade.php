@extends('layouts.app')
@section('title', 'Tawaran untuk '.$offer->product->name)
@section('content')
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card overflow-hidden">
                <x-product-photo :product="$offer->product" />
                <div class="card-body">
                    <a href="{{ route('products.show', $offer->product) }}" class="fw-semibold">{{ $offer->product->name }}</a>
                    <div>Harga awal {{ Format::rupiah($offer->product->price) }}</div>
                    <div class="text-body-secondary">Penjual: {{ $offer->product->owner->name }}<br>Pembeli: {{ $offer->customer->name }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <h2 class="fs-5">Riwayat negosiasi</h2>
            @foreach ($thread as $step)
                <div @class(['card offer mb-2', 'ms-auto' => $step->isFromOwner()])>
                    <div class="card-body py-2">
                        <div class="d-flex justify-content-between gap-2">
                            <span>{{ $step->isFromOwner() ? $offer->product->owner->name.' (penjual)' : $offer->customer->name.' (pembeli)' }}</span>
                            <x-status :value="$step->status" class="align-self-start" />
                        </div>
                        <div class="fs-5 fw-semibold">{{ Format::rupiah($step->offered_price) }}</div>
                        @if ($step->message)<div>{{ $step->message }}</div>@endif
                        <div class="small text-body-secondary">{{ Format::date($step->created_at, true) }}</div>
                    </div>
                </div>
            @endforeach
            @if ($thread->last()->transaction)
                <a href="{{ route('transactions.show', $thread->last()->transaction) }}" class="btn btn-primary">Lihat transaksi</a>
            @endif
        </div>
    </div>
@endsection
