@extends('layouts.app')
@section('title', 'Transaksi')
@section('content')
    <x-filter placeholder="Cari barang, pembeli, atau penjual" :statuses="\App\Models\Transaction::PAYMENT_STATUSES" />
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>No.</th><th>Barang</th><th>Pembeli</th><th>Penjual</th><th>Tanggal</th><th>Status</th><th class="num">Harga akhir</th></tr></thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td class="text-nowrap"><a href="{{ route('transactions.show', $transaction) }}">{{ $transaction->code() }}</a></td>
                            <td>{{ $transaction->product->name }}</td>
                            <td>{{ $transaction->customer->name }}</td>
                            <td>{{ $transaction->owner->name }}</td>
                            <td class="text-nowrap">{{ Format::date($transaction->created_at) }}</td>
                            <td><x-status :value="$transaction->payment_status" /></td>
                            <td class="num">{{ Format::rupiah($transaction->final_price) }}</td>
                        </tr>
                    @empty
                        <x-empty colspan="7">Tidak ada transaksi yang cocok.</x-empty>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $transactions->links() }}</div>
@endsection
