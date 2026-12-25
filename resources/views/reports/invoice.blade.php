@extends('reports.pdf')
@section('title', 'Invoice '.$transaction->code())
@section('content')
    <div>Tanggal: {{ Format::date($transaction->created_at) }}</div>
    <table>
        <tr><td>Pembeli</td><td>{{ $transaction->customer->name }}</td></tr>
        <tr><td>Penjual</td><td>{{ $transaction->owner->name }}</td></tr>
        <tr><td>Barang</td><td>{{ $transaction->product->name }}</td></tr>
        <tr><td>Harga awal</td><td>{{ Format::rupiah($transaction->product->price) }}</td></tr>
        <tr class="total"><td>Harga akhir</td><td>{{ Format::rupiah($transaction->final_price) }}</td></tr>
        <tr><td>Metode</td><td>{{ Format::label($transaction->payment_method) }}</td></tr>
        <tr><td>Status</td><td>{{ Format::label($transaction->payment_status) }}</td></tr>
        <tr><td>Dibayar</td><td>{{ Format::date($transaction->paid_at, true) }}</td></tr>
    </table>
@endsection
