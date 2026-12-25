<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Support\Format;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function transactions(Request $request)
    {
        [$from, $to] = $this->period($request);
        $transactions = Transaction::visibleTo($request->user())
            ->with('product', 'customer', 'owner')
            ->whereBetween('created_at', [$from, $to])
            ->orderBy('created_at')
            ->get();

        return Pdf::loadView('reports.transactions', [
            'transactions' => $transactions,
            'total' => $transactions->where('payment_status', 'paid')->sum('final_price'),
            'period' => Format::date($from).' - '.Format::date($to),
            'printedBy' => $request->user()->name,
        ])->setPaper('a4', 'landscape')->stream('laporan-transaksi.pdf');
    }

    public function products(Request $request)
    {
        return Pdf::loadView('reports.products', [
            'products' => Product::visibleTo($request->user())->with('category', 'owner')->orderBy('name')->get(),
            'printedBy' => $request->user()->name,
        ])->setPaper('a4')->stream('laporan-barang.pdf');
    }

    public function invoice(Transaction $transaction)
    {
        Gate::authorize('view', $transaction);

        return Pdf::loadView('reports.invoice', ['transaction' => $transaction->load('product', 'customer', 'owner')])
            ->setPaper('a5')->stream($transaction->code().'.pdf');
    }

    /** @return array{Carbon, Carbon} */
    private function period(Request $request): array
    {
        $data = $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from']]);

        return [
            Carbon::parse($data['from'] ?? now()->startOfMonth())->startOfDay(),
            Carbon::parse($data['to'] ?? now())->endOfDay(),
        ];
    }
}
