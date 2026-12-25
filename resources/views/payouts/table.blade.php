<div class="card">
    <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Riwayat pencairan</h2></div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Tanggal</th>@if (auth()->user()->isAdmin())<th>Penjual</th>@endif<th>Rekening</th><th>Status</th><th class="num">Jumlah</th>@if (auth()->user()->isAdmin())<th></th>@endif</tr></thead>
            <tbody>
                @forelse ($payouts as $payout)
                    <tr>
                        <td class="text-nowrap">{{ Format::date($payout->created_at) }}</td>
                        @if (auth()->user()->isAdmin())<td>{{ $payout->owner->name }}</td>@endif
                        <td>{{ $payout->bank_name }} {{ $payout->account_number }}<div class="small text-body-secondary">a.n. {{ $payout->account_holder }}</div></td>
                        <td><x-status :value="$payout->status" />@if ($payout->note)<div class="small text-body-secondary">{{ $payout->note }}</div>@endif</td>
                        <td class="num">{{ Format::rupiah($payout->amount) }}</td>
                        @if (auth()->user()->isAdmin())
                            <td class="text-end">
                                @if ($payout->status === 'requested')
                                    <x-confirm :id="'transfer-'.$payout->id" :action="route('payouts.transfer', $payout)" label="Tandai ditransfer" title="Tandai sudah ditransfer?" button="btn-sm btn-primary">Lakukan hanya setelah Anda mentransfer {{ Format::rupiah($payout->amount) }} ke {{ $payout->account_holder }}.</x-confirm>
                                    <x-confirm :id="'tolak-'.$payout->id" :action="route('payouts.decline', $payout)" label="Tolak" title="Tolak permintaan ini?" button="btn-sm btn-outline-danger">
                                        <label for="note-{{ $payout->id }}" class="form-label">Alasan</label>
                                        <input id="note-{{ $payout->id }}" name="note" class="form-control" maxlength="255" required>
                                    </x-confirm>
                                @endif
                            </td>
                        @endif
                    </tr>
                @empty
                    <x-empty colspan="6">Belum ada pencairan.</x-empty>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $payouts->links() }}</div>
