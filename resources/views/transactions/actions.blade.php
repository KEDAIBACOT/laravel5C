@php
    $user = auth()->user();
    $stage = $transaction->stage();
    $isBuyer = $user->id === $transaction->customer_id;
    $guide = [
        'unpaid' => $isBuyer ? 'Transfer sesuai harga akhir, lalu unggah buktinya.' : 'Menunggu pembeli membayar.',
        'waiting_verification' => $user->isAdmin() ? 'Cocokkan bukti dengan mutasi rekening.' : 'Admin sedang memeriksa bukti transfer.',
        'to_ship' => $user->id === $transaction->owner_id ? 'Pembayaran sudah diterima. Kirim barang ke pembeli.' : 'Menunggu penjual mengirim barang.',
        'shipped' => $isBuyer ? 'Tekan tombol di bawah setelah barang sampai.' : 'Barang dalam perjalanan ke pembeli.',
        'completed' => 'Barang sudah diterima pembeli.',
        'failed' => 'Transaksi ini batal.',
        'refunded' => 'Dana sudah dikembalikan ke pembeli.',
    ][$stage];
@endphp
<div class="card mb-3">
    <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Langkah berikutnya</h2></div>
    <div class="card-body d-grid gap-3">
        <p class="mb-0">{{ $guide }}</p>
        @if ($stage === 'unpaid' && $transaction->payment_note)
            <div class="alert alert-warning mb-0">Bukti sebelumnya ditolak: {{ $transaction->payment_note }}</div>
        @endif
        @can('pay', $transaction)
            <div>
                <div class="text-body-secondary">Transfer {{ Format::rupiah($transaction->final_price) }} ke</div>
                <div class="fw-semibold">{{ config('preloved.bank.name') }} {{ config('preloved.bank.number') }}</div>
                <div>a.n. {{ config('preloved.bank.holder') }}</div>
            </div>
            <form method="post" enctype="multipart/form-data" action="{{ route('transactions.proof.store', $transaction) }}" class="d-grid gap-3">
                @csrf
                <div>
                    <label for="shipping_address" class="form-label">Alamat pengiriman</label>
                    <textarea id="shipping_address" name="shipping_address" rows="3" maxlength="500" class="form-control @error('shipping_address') is-invalid @enderror" required>{{ old('shipping_address', $transaction->shipping_address) }}</textarea>
                </div>
                <div>
                    <label for="proof" class="form-label">Bukti transfer</label>
                    <input type="file" id="proof" name="proof" accept="image/jpeg,image/png,image/webp" class="form-control @error('proof') is-invalid @enderror" required>
                    <div class="form-text">JPG, PNG, atau WebP. Maksimal 2 MB.</div>
                </div>
                <button class="btn btn-primary">Kirim bukti transfer</button>
            </form>
        @endcan
        @can('verify', $transaction)
            <a href="{{ route('transactions.proof.show', $transaction) }}" target="_blank"><img src="{{ route('transactions.proof.show', $transaction) }}" alt="Bukti transfer {{ $transaction->code() }}" class="img-fluid rounded border" style="max-height: 20rem"></a>
            <div><x-confirm id="setujui-bukti" :action="route('transactions.approve', $transaction)" label="Setujui pembayaran" title="Setujui pembayaran {{ Format::rupiah($transaction->final_price) }}?" button="btn-primary">Pastikan dananya sudah masuk ke rekening platform.</x-confirm></div>
            <form method="post" action="{{ route('transactions.proof.reject', $transaction) }}" class="d-grid gap-2">
                @csrf @method('patch')
                <div><x-input name="note" label="Alasan penolakan" maxlength="255" required /></div>
                <button class="btn btn-outline-danger">Tolak bukti</button>
            </form>
        @endcan
        @can('ship', $transaction)
            <form method="post" action="{{ route('transactions.ship', $transaction) }}" class="d-grid gap-3">
                @csrf @method('patch')
                <div><x-input name="courier" label="Kurir" maxlength="50" placeholder="JNE, J&T, SiCepat" required /></div>
                <div><x-input name="tracking_number" label="Nomor resi" maxlength="60" required /></div>
                <button class="btn btn-primary">Catat pengiriman</button>
            </form>
        @endcan
        @can('receive', $transaction)
            <div><x-confirm id="terima" :action="route('transactions.receive', $transaction)" label="Barang sudah diterima" title="Barang sudah diterima?" button="btn-primary">Setelah dikonfirmasi, transaksi selesai dan dana tidak dapat dikembalikan.</x-confirm></div>
        @endcan
        @can('cancel', $transaction)
            <div><x-confirm id="gagal" :action="route('transactions.fail', $transaction)" label="Batalkan transaksi" title="Batalkan transaksi ini?" button="btn-outline-danger">Barang akan tersedia kembali untuk pembeli lain.</x-confirm></div>
        @endcan
        @can('refund', $transaction)
            <div><x-confirm id="refund" :action="route('transactions.refund', $transaction)" label="Catat refund" title="Catat refund ke pembeli?" button="btn-outline-danger">Kembalikan {{ Format::rupiah($transaction->final_price) }} ke pembeli secara manual. Barang akan tersedia kembali.</x-confirm></div>
        @endcan
    </div>
</div>
