@extends('layouts.app')
@section('title', 'Moderasi laporan')
@section('content')
    <x-filter :statuses="\App\Models\ProductReport::STATUSES" />
    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Barang</th><th>Alasan</th><th>Pelapor</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td><a href="{{ route('products.show', $report->product) }}">{{ $report->product->name }}</a><div class="small text-body-secondary">{{ $report->product->owner->name }}</div></td>
                            <td>{{ Format::label($report->reason) }}@if ($report->description)<div class="small text-body-secondary">{{ $report->description }}</div>@endif</td>
                            <td>{{ $report->reporter->name }}</td>
                            <td class="text-nowrap">{{ Format::date($report->created_at) }}</td>
                            <td><x-status :value="$report->status" />@if ($report->handler)<div class="small text-body-secondary">oleh {{ $report->handler->name }}</div>@endif</td>
                            <td class="text-end text-nowrap">
                                @if ($report->status === 'open')
                                    <x-confirm :id="'terbukti-'.$report->id" :action="route('product-reports.uphold', $report)" label="Sembunyikan barang" title="Sembunyikan {{ $report->product->name }}?" button="btn-sm btn-outline-danger">Barang hilang dari katalog dan tawaran yang berjalan dibatalkan.</x-confirm>
                                    <x-confirm :id="'tutup-'.$report->id" :action="route('product-reports.dismiss', $report)" label="Tutup laporan" title="Tutup laporan ini?" button="btn-sm btn-outline-secondary">Barang tetap tampil di katalog.</x-confirm>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <x-empty colspan="6">Tidak ada laporan.</x-empty>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $reports->links() }}</div>
@endsection
