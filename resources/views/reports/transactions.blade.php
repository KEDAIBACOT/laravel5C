@extends('reports.pdf')
@section('title', 'Laporan Transaksi')
@section('content')
    <div>Periode: {{ $period }}</div>
    <table>
        <thead><tr><th>No.</th><th>Tanggal</th><th>Barang</th><th>Pembeli</th><th>Penjual</th><th>Status</th><th class="num">Harga akhir</th></tr></thead>
        <tbody>
            @forelse ($transactions as $transaction)
                <tr><td>{{ $transaction->code() }}</td><td>{{ Format::date($transaction->created_at) }}</td><td>{{ $transaction->product->name }}</td><td>{{ $transaction->customer->name }}</td><td>{{ $transaction->owner->name }}</td><td>{{ Format::label($transaction->payment_status) }}</td><td class="num">{{ Format::rupiah($transaction->final_price) }}</td></tr>
            @empty
                <tr><td colspan="7">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
            <tr class="total"><td colspan="6">Total transaksi lunas</td><td class="num">{{ Format::rupiah($total) }}</td></tr>
        </tbody>
    </table>
    <div class="sign">Banjarbaru, {{ Format::date(now()) }}<p></p><div>{{ $printedBy }}</div></div>
@endsection
