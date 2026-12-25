@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="row g-3 mb-4">
        @foreach ($stats as [$label, $value, $route])
            <div class="col-6 col-xl-3">
                <a href="{{ route($route) }}" class="card stat h-100 text-decoration-none">
                    <div class="card-body">
                        <div class="text-body-secondary">{{ $label }}</div>
                        <div class="value text-body">{{ $value }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    <div class="row g-3">
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Tawaran yang menunggu jawaban</h2></div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Barang</th><th>Pembeli</th><th class="num">Tawaran</th></tr></thead>
                        <tbody>
                            @forelse ($pendingOffers as $offer)
                                <tr>
                                    <td><a href="{{ route('offers.show', $offer) }}">{{ $offer->product->name }}</a></td>
                                    <td>{{ $offer->customer->name }}</td>
                                    <td class="num">{{ Format::rupiah($offer->offered_price) }}</td>
                                </tr>
                            @empty
                                <x-empty colspan="3">Tidak ada tawaran yang menunggu.</x-empty>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Transaksi terbaru</h2></div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Barang</th><th>Status</th><th class="num">Harga</th></tr></thead>
                        <tbody>
                            @forelse ($latestTransactions as $transaction)
                                <tr>
                                    <td><a href="{{ route('transactions.show', $transaction) }}">{{ $transaction->product->name }}</a></td>
                                    <td><x-status :value="$transaction->payment_status" /></td>
                                    <td class="num">{{ Format::rupiah($transaction->final_price) }}</td>
                                </tr>
                            @empty
                                <x-empty colspan="3">Belum ada transaksi.</x-empty>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
