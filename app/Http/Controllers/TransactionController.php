<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function __construct(private TransactionService $transactions) {}

    public function index(Request $request)
    {
        $transactions = Transaction::with('product', 'customer', 'owner')
            ->when($request->string('q')->trim()->value(), fn ($query, $q) => $query->where(fn ($w) => $w
                ->whereRelation('product', 'name', 'like', "%{$q}%")
                ->orWhereRelation('customer', 'name', 'like', "%{$q}%")
                ->orWhereRelation('owner', 'name', 'like', "%{$q}%")))
            ->when($request->input('status'), fn ($query, $status) => $query->where('payment_status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        return view('transactions.show', [
            'transaction' => $transaction->load('product', 'customer', 'owner', 'offer', 'review'),
        ]);
    }

    public function pay(Transaction $transaction)
    {
        $this->transactions->markPaid($transaction);

        return back()->with('success', 'Pembayaran dicatat lunas.');
    }

    public function fail(Transaction $transaction)
    {
        $this->transactions->markFailed($transaction);

        return back()->with('success', 'Transaksi dibatalkan. Barang tersedia kembali.');
    }

    public function refund(Transaction $transaction)
    {
        $this->transactions->refund($transaction);

        return back()->with('success', 'Dana dikembalikan. Barang tersedia kembali.');
    }
}
