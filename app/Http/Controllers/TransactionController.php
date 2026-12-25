<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{
    public function __construct(private TransactionService $transactions) {}

    public function index(Request $request)
    {
        $transactions = Transaction::visibleTo($request->user())->with('product', 'customer', 'owner')
            ->when($request->string('q')->trim()->value(), fn ($query, $q) => $query->where(fn ($w) => $w
                ->whereRelation('product', 'name', 'like', "%{$q}%")
                ->orWhereRelation('customer', 'name', 'like', "%{$q}%")
                ->orWhereRelation('owner', 'name', 'like', "%{$q}%")))
            ->when(in_array($request->input('status'), Transaction::STAGES, true), fn ($query) => $query->atStage($request->input('status')))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        Gate::authorize('view', $transaction);

        return view('transactions.show', [
            'transaction' => $transaction->load('product', 'customer', 'owner', 'offer', 'review'),
        ]);
    }

    public function uploadProof(Request $request, Transaction $transaction)
    {
        Gate::authorize('pay', $transaction);
        $data = $request->validate([
            'shipping_address' => ['required', 'string', 'min:10', 'max:500'],
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Disk "local" bersifat privat: berkas tidak bisa dibuka langsung lewat URL.
        $path = $request->file('proof')->store('payment-proofs', 'local');
        $this->transactions->submitProof($transaction, $path, $data['shipping_address']);

        return back()->with('success', 'Bukti transfer terkirim. Admin akan memeriksanya.');
    }

    public function proof(Transaction $transaction)
    {
        Gate::authorize('viewProof', $transaction);

        return Storage::disk('local')->response($transaction->payment_proof);
    }

    public function approve(Transaction $transaction)
    {
        Gate::authorize('verify', $transaction);
        $this->transactions->markPaid($transaction);

        return back()->with('success', 'Pembayaran disetujui.');
    }

    public function rejectProof(Request $request, Transaction $transaction)
    {
        Gate::authorize('verify', $transaction);
        $data = $request->validate(['note' => ['required', 'string', 'max:255']]);
        $path = $transaction->payment_proof;
        $this->transactions->rejectProof($transaction, $data['note']);
        Storage::disk('local')->delete($path);

        return back()->with('success', 'Bukti ditolak. Pembeli dapat mengunggah ulang.');
    }

    public function ship(Request $request, Transaction $transaction)
    {
        Gate::authorize('ship', $transaction);
        $data = $request->validate([
            'courier' => ['required', 'string', 'max:50'],
            'tracking_number' => ['required', 'string', 'max:60'],
        ]);
        $this->transactions->ship($transaction, $data['courier'], $data['tracking_number']);

        return back()->with('success', 'Pengiriman dicatat.');
    }

    public function receive(Transaction $transaction)
    {
        Gate::authorize('receive', $transaction);
        $this->transactions->receive($transaction);

        return back()->with('success', 'Terima kasih. Transaksi selesai.');
    }

    public function fail(Transaction $transaction)
    {
        Gate::authorize('cancel', $transaction);
        $this->transactions->markFailed($transaction);

        return back()->with('success', 'Transaksi dibatalkan. Barang tersedia kembali.');
    }

    public function refund(Transaction $transaction)
    {
        Gate::authorize('refund', $transaction);
        $this->transactions->refund($transaction);

        return back()->with('success', 'Refund dicatat. Barang tersedia kembali.');
    }
}
