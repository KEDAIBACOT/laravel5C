@extends('layouts.app')
@section('title', 'Transaksi '.$transaction->code())
@section('actions')
    <a href="{{ route('reports.invoice', $transaction) }}" target="_blank" class="btn btn-outline-secondary">Cetak invoice</a>
@endsection
@section('content')
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Barang</dt><dd class="col-sm-8"><a href="{{ route('products.show', $transaction->product) }}">{{ $transaction->product->name }}</a></dd>
                        <dt class="col-sm-4">Harga awal</dt><dd class="col-sm-8">{{ Format::rupiah($transaction->product->price) }}</dd>
                        <dt class="col-sm-4">Harga akhir</dt><dd class="col-sm-8 fw-semibold">{{ Format::rupiah($transaction->final_price) }}</dd>
                        <dt class="col-sm-4">Pembeli</dt><dd class="col-sm-8">{{ $transaction->customer->name }}</dd>
                        <dt class="col-sm-4">Penjual</dt><dd class="col-sm-8">{{ $transaction->owner->name }}</dd>
                        <dt class="col-sm-4">Metode</dt><dd class="col-sm-8">{{ Format::label($transaction->payment_method) }}</dd>
                        <dt class="col-sm-4">Pembayaran</dt><dd class="col-sm-8"><x-status :value="$transaction->payment_status" /></dd>
                        <dt class="col-sm-4">Dibuat</dt><dd class="col-sm-8">{{ Format::date($transaction->created_at, true) }}</dd>
                        <dt class="col-sm-4">Dibayar</dt><dd class="col-sm-8">{{ Format::date($transaction->paid_at, true) }}</dd>
                        <dt class="col-sm-4">Negosiasi</dt><dd class="col-sm-8 mb-0"><a href="{{ route('offers.show', $transaction->offer) }}">Lihat riwayat tawaran</a></dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            @if ($transaction->payment_status === 'unpaid' || ($transaction->payment_status === 'paid' && auth()->user()->isAdmin()))
                <div class="card mb-3">
                    <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Tindakan</h2></div>
                    <div class="card-body d-flex flex-wrap gap-2">
                        @if ($transaction->payment_status === 'unpaid')
                            @can('verify', $transaction)
                            <x-confirm id="lunas" :action="route('transactions.pay', $transaction)" label="Catat lunas" title="Catat pembayaran lunas?" button="btn-primary">Status barang berubah menjadi terjual.</x-confirm>
                            @endcan
                            <x-confirm id="gagal" :action="route('transactions.fail', $transaction)" label="Batalkan transaksi" title="Batalkan transaksi ini?" button="btn-outline-danger">Barang akan tersedia kembali untuk pembeli lain.</x-confirm>
                        @else
                            <x-confirm id="refund" :action="route('transactions.refund', $transaction)" label="Kembalikan dana" title="Kembalikan dana ke pembeli?" button="btn-outline-danger">Barang akan tersedia kembali untuk pembeli lain.</x-confirm>
                        @endif
                    </div>
                </div>
            @endif
            @if ($transaction->review)
                <div class="card">
                    <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Ulasan pembeli</h2></div>
                    <div class="card-body"><x-stars :rating="$transaction->review->rating" /><p class="mb-0">{{ $transaction->review->comment }}</p></div>
                </div>
            @endif
        </div>
    </div>
@endsection
