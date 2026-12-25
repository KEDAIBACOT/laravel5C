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
                        @if (auth()->id() !== $transaction->customer_id)<dt class="col-sm-4">Komisi platform</dt><dd class="col-sm-8">{{ Format::rupiah($transaction->commission) }}</dd>@endif
                        <dt class="col-sm-4">Pembeli</dt><dd class="col-sm-8">{{ $transaction->customer->name }}</dd>
                        <dt class="col-sm-4">Penjual</dt><dd class="col-sm-8">{{ $transaction->owner->name }}</dd>
                        <dt class="col-sm-4">Metode</dt><dd class="col-sm-8">{{ Format::label($transaction->payment_method) }}</dd>
                        <dt class="col-sm-4">Status</dt><dd class="col-sm-8"><x-status :value="$transaction->stage()" /></dd>
                        <dt class="col-sm-4">Dibuat</dt><dd class="col-sm-8">{{ Format::date($transaction->created_at, true) }}</dd>
                        <dt class="col-sm-4">Dibayar</dt><dd class="col-sm-8">{{ Format::date($transaction->paid_at, true) }}</dd>
                        @if ($transaction->shipping_address)<dt class="col-sm-4">Alamat kirim</dt><dd class="col-sm-8" style="white-space: pre-line">{{ $transaction->shipping_address }}</dd>@endif
                        @if ($transaction->shipped_at)
                            <dt class="col-sm-4">Pengiriman</dt><dd class="col-sm-8">{{ $transaction->courier }}, resi {{ $transaction->tracking_number }}<br>{{ Format::date($transaction->shipped_at, true) }}</dd>
                        @endif
                        @if ($transaction->received_at)<dt class="col-sm-4">Diterima</dt><dd class="col-sm-8">{{ Format::date($transaction->received_at, true) }}</dd>@endif
                        @can('viewProof', $transaction)<dt class="col-sm-4">Bukti transfer</dt><dd class="col-sm-8"><a href="{{ route('transactions.proof.show', $transaction) }}" target="_blank">Lihat bukti</a></dd>@endcan
                        <dt class="col-sm-4">Negosiasi</dt><dd class="col-sm-8 mb-0"><a href="{{ route('offers.show', $transaction->offer) }}">Lihat riwayat tawaran</a></dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            @include('transactions.actions')
            @can('review', $transaction)
                <form method="post" action="{{ route('reviews.store', $transaction) }}" class="card mb-3">
                    @csrf
                    <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Beri ulasan untuk {{ $transaction->owner->name }}</h2></div>
                    <div class="card-body d-grid gap-3">
                        <fieldset>
                            <legend class="form-label fs-6">Nilai</legend>
                            @foreach ([5 => 'Sangat baik', 4 => 'Baik', 3 => 'Cukup', 2 => 'Kurang', 1 => 'Buruk'] as $value => $label)
                                <div class="form-check"><input type="radio" class="form-check-input" id="nilai-{{ $value }}" name="rating" value="{{ $value }}" required @checked((int) old('rating', 5) === $value)><label class="form-check-label" for="nilai-{{ $value }}"><x-stars :rating="$value" /> {{ $label }}</label></div>
                            @endforeach
                        </fieldset>
                        <div>
                            <label for="comment" class="form-label">Komentar (opsional)</label>
                            <textarea id="comment" name="comment" rows="3" maxlength="500" class="form-control">{{ old('comment') }}</textarea>
                        </div>
                        <button class="btn btn-primary">Kirim ulasan</button>
                    </div>
                </form>
            @endcan
            @if ($transaction->review)
                <div class="card">
                    <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Ulasan pembeli</h2></div>
                    <div class="card-body"><x-stars :rating="$transaction->review->rating" /><p class="mb-0">{{ $transaction->review->comment }}</p></div>
                </div>
            @endif
        </div>
    </div>
@endsection
