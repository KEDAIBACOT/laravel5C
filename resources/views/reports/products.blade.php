@extends('reports.pdf')
@section('title', 'Laporan Barang')
@section('content')
    <div>Jumlah barang: {{ $products->count() }}</div>
    <table>
        <thead><tr><th>Barang</th><th>Kategori</th><th>Penjual</th><th>Kondisi</th><th>Status</th><th class="num">Harga</th></tr></thead>
        <tbody>
            @forelse ($products as $product)
                <tr><td>{{ $product->name }}</td><td>{{ $product->category->name }}</td><td>{{ $product->owner->name }}</td><td>{{ Format::label($product->condition) }}</td><td>{{ Format::label($product->status) }}</td><td class="num">{{ Format::rupiah($product->price) }}</td></tr>
            @empty
                <tr><td colspan="6">Belum ada barang.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="sign">Banjarbaru, {{ Format::date(now()) }}<p></p><div>{{ $printedBy }}</div></div>
@endsection
