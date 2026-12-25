@extends('layouts.app')
@section('title', $product->name)
@section('actions')
    @can('manage', $product)
    @if ($product->isAvailable())
        <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-secondary">Ubah</a>
    @endif
    <x-confirm id="hapus-barang" :action="route('products.destroy', $product)" method="delete" label="Hapus" title="Hapus {{ $product->name }}?" button="btn-outline-danger">Foto, tawaran, dan pesan barang ini ikut terhapus. Tindakan ini tidak dapat dibatalkan.</x-confirm>
    @endcan
@endsection
@section('content')
    @if ($product->isHidden())
        <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>Barang ini disembunyikan dari katalog sejak {{ Format::date($product->hidden_at) }}. Alasan: {{ $product->hidden_reason }}.</span>
            @if (auth()->user()->isAdmin())
                <x-confirm id="tampilkan" :action="route('products.restore', $product)" label="Tampilkan lagi" title="Tampilkan barang ini lagi?" button="btn-sm btn-outline-secondary">Barang akan muncul kembali di katalog.</x-confirm>
            @endif
        </div>
    @endif
    <div class="row g-3">
        <div class="col-lg-5">
            @include('products.gallery')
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
        @can('offer', $product)
            <div class="col-12">
                <form method="post" action="{{ route('offers.store', $product) }}" class="card">
                    @csrf
                    <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Ajukan tawaran</h2></div>
                    <div class="card-body row g-3">
                        @include('offers.fields', ['max' => $product->price])
                        <div class="col-12"><button class="btn btn-primary">Kirim tawaran</button></div>
                    </div>
                </form>
            </div>
        @endcan
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h2 class="card-title fs-6 fw-semibold">{{ auth()->user()->isCustomer() ? 'Tawaran Anda' : 'Tawaran untuk barang ini' }}</h2></div>
                @include('offers.table', ['offers' => $offers, 'withProduct' => false])
            </div>
        </div>
    </div>
@endsection
