<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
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
}
