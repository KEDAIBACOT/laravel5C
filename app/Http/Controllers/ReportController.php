<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Support\Csv;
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

    public function transactionsCsv(Request $request)
    {
        [$from, $to] = $this->period($request);
        $rows = Transaction::visibleTo($request->user())->with('product', 'customer', 'owner')
            ->whereBetween('created_at', [$from, $to])->orderBy('id')->lazy()
            ->map(fn ($t) => [
                $t->code(), $t->created_at->format('Y-m-d H:i'), $t->product->name, $t->customer->name, $t->owner->name,
                Format::label($t->stage()), (float) $t->final_price, (float) $t->commission, (float) $t->final_price - (float) $t->commission,
            ]);

        return Csv::download('transaksi.csv', ['No.', 'Tanggal', 'Barang', 'Pembeli', 'Penjual', 'Status', 'Harga akhir', 'Komisi', 'Diterima penjual'], $rows);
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
