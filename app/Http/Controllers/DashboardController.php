<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\Product;
use App\Models\Transaction;
use App\Support\Format;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'stats' => [
                ['Barang tersedia', Product::where('status', 'available')->count(), 'products.index'],
                ['Menunggu jawaban', Offer::where('status', 'pending')->count(), 'offers.index'],
                ['Belum dibayar', Transaction::where('payment_status', 'unpaid')->count(), 'transactions.index'],
                ['Nilai penjualan', Format::rupiah(Transaction::where('payment_status', 'paid')->sum('final_price')), 'transactions.index'],
            ],
            'pendingOffers' => Offer::with('product', 'customer')->where('status', 'pending')->latest('id')->take(5)->get(),
            'latestTransactions' => Transaction::with('product')->latest('id')->take(5)->get(),
        ]);
    }
}
