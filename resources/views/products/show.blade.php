@extends('layouts.app')
@section('title', $product->name)
@section('actions')
    @if ($product->isAvailable())
        <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-secondary">Ubah</a>
    @endif
    <x-confirm id="hapus-barang" :action="route('products.destroy', $product)" method="delete" label="Hapus" title="Hapus {{ $product->name }}?" button="btn-outline-danger">Foto, tawaran, dan pesan barang ini ikut terhapus. Tindakan ini tidak dapat dibatalkan.</x-confirm>
@endsection
@section('content')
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
        @if ($product->isAvailable())
            <div class="col-12">
                <form method="post" action="{{ route('offers.store', $product) }}" class="card">
                    @csrf
                    <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Ajukan tawaran</h2></div>
                    <div class="card-body row g-3">
                        <div class="col-md-4">
                            <label for="customer_id" class="form-label">Pembeli</label>
                            <select id="customer_id" name="customer_id" class="form-select" required>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @include('offers.fields', ['max' => $product->price])
                        <div class="col-12"><button class="btn btn-primary">Kirim tawaran</button></div>
                    </div>
                </form>
            </div>
        @endif
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Tawaran untuk barang ini</h2></div>
                @include('offers.table', ['offers' => $offers, 'withProduct' => false])
            </div>
        </div>
    </div>
@endsection
