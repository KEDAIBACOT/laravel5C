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
                    @unless (auth()->user()->isAdmin())
                        <a href="{{ route('messages.show', [$offer->product, auth()->id() === $offer->customer_id ? $offer->product->owner : $offer->customer]) }}" class="btn btn-sm btn-outline-secondary mt-2">Buka chat</a>
                    @endunless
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
            @php($last = $thread->last())
            @if ($last->isPending())
                <div class="card mt-3">
                    <div class="card-header"><h3 class="card-title fs-6 fw-semibold">Giliran {{ $last->isFromOwner() ? 'pembeli' : 'penjual' }} menjawab {{ Format::rupiah($last->offered_price) }}</h3></div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-2">
                            @can('respond', $last)
                            <x-confirm id="setujui" :action="route('offers.accept', $last)" label="Setujui" title="Setujui harga {{ Format::rupiah($last->offered_price) }}?" button="btn-primary">Barang akan dipesan untuk {{ $offer->customer->name }} dan tawaran lain otomatis ditolak.</x-confirm>
                            <x-confirm id="tolak" :action="route('offers.reject', $last)" label="Tolak" title="Tolak tawaran ini?" button="btn-outline-danger">Negosiasi ini akan ditutup.</x-confirm>
                            @endcan
                            @can('cancel', $last)
                            <x-confirm id="batal" :action="route('offers.cancel', $last)" label="Batalkan" title="Batalkan tawaran ini?" button="btn-outline-secondary">Tawaran akan ditarik dan negosiasi ditutup.</x-confirm>
                            @endcan
                        </div>
                        @can('respond', $last)
                        <form method="post" action="{{ route('offers.counter', $last) }}" class="row g-3 mt-1">
                            @csrf
                            @include('offers.fields', ['max' => $offer->product->price])
                            <div class="col-12"><button class="btn btn-outline-primary">Kirim penawaran balik</button></div>
                        </form>
                        @endcan
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
