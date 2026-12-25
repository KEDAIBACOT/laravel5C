@extends('layouts.app')
@section('title', $product->name)
@section('content')
    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card overflow-hidden"><x-product-photo :product="$product" /></div>
        </div>
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body">
                    <div class="fs-3 fw-semibold">{{ Format::rupiah($product->price) }}</div>
                    <p><x-status :value="$product->status" /></p>
                    <p style="white-space: pre-line">{{ $product->description }}</p>
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Kondisi</dt><dd class="col-sm-9">{{ Format::label($product->condition) }}</dd>
                        <dt class="col-sm-3">Kategori</dt><dd class="col-sm-9">{{ $product->category->name }}</dd>
                        <dt class="col-sm-3">Penjual</dt><dd class="col-sm-9">{{ $product->owner->name }}</dd>
                        <dt class="col-sm-3">Ditambahkan</dt><dd class="col-sm-9 mb-0">{{ Format::date($product->created_at) }}</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Tawaran untuk barang ini</h2></div>
                @include('offers.table', ['offers' => $offers, 'withProduct' => false])
            </div>
        </div>
    </div>
@endsection
