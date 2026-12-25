@extends('layouts.app')
@section('title', 'Pencairan dana')
@section('actions')
    <a href="{{ route('payouts.export') }}" class="btn btn-outline-secondary">Unduh CSV</a>
@endsection
@section('content')
    <div class="card stat mb-3" style="max-width: 20rem"><div class="card-body"><div class="text-body-secondary">Komisi dari transaksi selesai</div><div class="value">{{ Format::rupiah($revenue) }}</div></div></div>
    <x-filter :statuses="\App\Models\Payout::STATUSES" />
    @include('payouts.table')
    <div class="card mt-3">
        <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Saldo per penjual</h2></div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Penjual</th><th class="num">Pendapatan bersih</th><th class="num">Tertahan</th><th class="num">Dicairkan</th><th class="num">Bisa dicairkan</th></tr></thead>
                <tbody>
                    @forelse ($balances as $row)
                        <tr><td>{{ $row['owner']->name }}</td>@foreach (['earned', 'held', 'withdrawn', 'available'] as $key)<td class="num">{{ Format::rupiah($row[$key]) }}</td>@endforeach</tr>
                    @empty
                        <x-empty colspan="5">Belum ada penjual.</x-empty>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
