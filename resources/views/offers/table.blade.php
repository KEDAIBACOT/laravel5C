<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr>@if ($withProduct)<th>Barang</th>@endif<th>Pembeli</th><th>Diajukan oleh</th><th>Tanggal</th><th>Status</th><th class="num">Tawaran</th><th></th></tr></thead>
        <tbody>
            @forelse ($offers as $offer)
                <tr>
                    @if ($withProduct)<td>{{ $offer->product->name }}</td>@endif
                    <td>{{ $offer->customer->name }}</td>
                    <td>{{ $offer->isFromOwner() ? 'Penjual' : 'Pembeli' }}</td>
                    <td class="text-nowrap">{{ Format::date($offer->created_at, true) }}</td>
                    <td><x-status :value="$offer->status" /></td>
                    <td class="num">{{ Format::rupiah($offer->offered_price) }}</td>
                    <td class="text-end"><a href="{{ route('offers.show', $offer) }}" aria-label="Lihat tawaran {{ $offer->customer->name }} untuk {{ $offer->product->name }}">Lihat</a></td>
                </tr>
            @empty
                <x-empty :colspan="$withProduct ? 7 : 6">Belum ada tawaran.</x-empty>
            @endforelse
        </tbody>
    </table>
</div>
