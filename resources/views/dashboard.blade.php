@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="row g-3 mb-4">
        @foreach ($stats as $stat)
            @php([$label, $value, $route] = $stat)
            <div class="col-6 col-xl-3">
                <a href="{{ route($route, $stat[3] ?? []) }}" class="card stat h-100 text-decoration-none">
                    <div class="card-body">
                        <div class="text-body-secondary">{{ $label }}</div>
                        <div class="value text-body">{{ $value }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    <div class="row g-3 mb-3">
        @foreach (['monthly' => (auth()->user()->isCustomer() ? 'Belanja' : 'Penjualan').' enam bulan terakhir', 'byCategory' => (auth()->user()->isCustomer() ? 'Barang dibeli' : 'Barang terjual').' per kategori'] as $id => $title)
            <div class="col-xl-6">
                <div class="card h-100">
                    <div class="card-header"><h2 class="card-title fs-6 fw-semibold">{{ $title }}</h2></div>
                    <div class="card-body">
                        @if ($$id->sum() > 0)
                            <div style="height: 240px"><canvas id="chart-{{ $id }}" role="img" aria-label="{{ $title }}: {{ $$id->map(fn ($v, $k) => $k.' '.($id === 'monthly' ? Format::rupiah($v) : $v))->implode(', ') }}"></canvas></div>
                        @else
                            <p class="text-body-secondary mb-0">Belum ada transaksi lunas.</p>
                        @endif
                    </div>
                </div>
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
                                    <td><x-status :value="$transaction->stage()" /></td>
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
@push('scripts')
    <script src="{{ asset('dist/js/chart.min.js') }}"></script>
    <script>
        (() => {
            const rupiah = value => 'Rp' + Number(value).toLocaleString('id-ID');
            const draw = (id, data, money) => {
                const canvas = document.getElementById('chart-' + id);
                if (!canvas) return;
                const axis = money ? 'x' : 'y';
                new Chart(canvas, {
                    type: 'bar',
                    data: { labels: Object.keys(data), datasets: [{ data: Object.values(data), backgroundColor: '#4c8a78', borderRadius: 4, maxBarThickness: 36 }] },
                    options: {
                        indexAxis: axis,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false }, tooltip: { callbacks: { label: item => money ? rupiah(item.raw) : item.raw + ' barang' } } },
                        scales: {
                            [axis]: { grid: { display: false }, ticks: { color: '#7c8a85' } },
                            [money ? 'y' : 'x']: { beginAtZero: true, grid: { color: 'rgba(128,128,128,.2)' }, ticks: { color: '#7c8a85', precision: 0, callback: value => money ? rupiah(value) : value } },
                        },
                    },
                });
            };
            draw('monthly', @json($monthly), true);
            draw('byCategory', @json($byCategory), false);
        })();
    </script>
@endpush
