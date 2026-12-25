@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
    <div class="row g-3">
        <div class="col-lg-6">
            <form action="{{ route('reports.transactions') }}" target="_blank" class="card h-100">
                <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Laporan transaksi</h2></div>
                <div class="card-body row g-3">
                    <div class="col-sm-6"><x-input name="from" label="Dari tanggal" type="date" :value="now()->startOfMonth()->toDateString()" required /></div>
                    <div class="col-sm-6"><x-input name="to" label="Sampai tanggal" type="date" :value="now()->toDateString()" required /></div>
                </div>
                <div class="card-footer d-flex gap-2">
                    <button class="btn btn-primary">Cetak PDF</button>
                    <button class="btn btn-outline-secondary" formaction="{{ route('reports.transactions.csv') }}">Unduh CSV</button>
                </div>
            </form>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Laporan barang</h2></div>
                <div class="card-body">Daftar {{ auth()->user()->isAdmin() ? 'semua barang' : 'barang Anda' }} beserta harga dan statusnya saat ini.</div>
                <div class="card-footer"><a href="{{ route('reports.products') }}" target="_blank" class="btn btn-primary">Cetak PDF</a></div>
            </div>
        </div>
    </div>
@endsection
