@extends('layouts.app')
@section('title', 'Tawaran')
@section('content')
    <x-filter placeholder="Cari barang atau pembeli" :statuses="\App\Models\Offer::STATUSES" />
    <div class="card">@include('offers.table', ['withProduct' => true])</div>
    <div class="mt-3">{{ $offers->links() }}</div>
@endsection
