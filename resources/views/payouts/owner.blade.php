@extends('layouts.app')
@section('title', 'Saldo')
@section('actions')
    <a href="{{ route('payouts.export') }}" class="btn btn-outline-secondary">Unduh CSV</a>
@endsection
@section('content')
    <div class="row g-3 mb-3">
        @foreach ([['Bisa dicairkan', 'available'], ['Menunggu barang diterima', 'held'], ['Total pendapatan bersih', 'earned'], ['Dicairkan atau diproses', 'withdrawn']] as [$label, $key])
            <div class="col-6 col-xl-3"><div class="card stat h-100"><div class="card-body"><div class="text-body-secondary">{{ $label }}</div><div class="value">{{ Format::rupiah($balance[$key]) }}</div></div></div></div>
        @endforeach
    </div>
    <p class="text-body-secondary">Pendapatan sudah dipotong komisi platform {{ config('preloved.commission_percent') }}% dan masuk ke saldo setelah pembeli menerima barang.</p>
    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <form method="post" action="{{ route('payouts.store') }}" class="card h-100">
                @csrf
                <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Cairkan saldo</h2></div>
                <div class="card-body">
                    @if ($account)
                        <x-input name="amount" label="Jumlah (Rp)" type="number" step="1" :min="config('preloved.min_payout')" required :help="'Dikirim ke '.$account->bank_name.' '.$account->account_number.' a.n. '.$account->account_holder" />
                    @else
                        <p class="mb-0">Isi rekening tujuan lebih dulu untuk mencairkan saldo.</p>
                    @endif
                </div>
                @if ($account)<div class="card-footer"><button class="btn btn-primary">Ajukan pencairan</button></div>@endif
            </form>
        </div>
        <div class="col-lg-6">
            <form method="post" action="{{ route('payouts.account') }}" class="card h-100">
                @csrf @method('put')
                <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Rekening tujuan</h2></div>
                <div class="card-body row g-3">
                    <div class="col-sm-5"><x-input name="bank_name" label="Nama bank" :value="$account?->bank_name" maxlength="50" required /></div>
                    <div class="col-sm-7"><x-input name="account_number" label="Nomor rekening" inputmode="numeric" :value="$account?->account_number" maxlength="30" required /></div>
                    <div class="col-12"><x-input name="account_holder" label="Nama pemilik rekening" :value="$account?->account_holder" maxlength="100" required /></div>
                </div>
                <div class="card-footer"><button class="btn btn-outline-primary">Simpan rekening</button></div>
            </form>
        </div>
    </div>
    @include('payouts.table')
@endsection
