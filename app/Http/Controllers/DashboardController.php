<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Services\SalesStatistics;
use App\Support\Format;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, SalesStatistics $statistics)
    {
        $user = $request->user();
        $waiting = $user->offersAwaitingReply();
        $transactions = fn () => Transaction::visibleTo($user);

        return view('dashboard', [
            'stats' => [
                $user->isCustomer()
                    ? ['Barang dibeli', $transactions()->where('payment_status', 'paid')->count(), 'transactions.index']
                    : ['Barang tersedia', Product::visibleTo($user)->where('status', 'available')->count(), 'products.index'],
                [$user->isAdmin() ? 'Tawaran berjalan' : 'Menunggu jawaban Anda', $waiting->count(), 'offers.index'],
                match (true) {
                    $user->isAdmin() => ['Perlu diverifikasi', $transactions()->atStage('waiting_verification')->count(), 'transactions.index', ['status' => 'waiting_verification']],
                    $user->isOwner() => ['Perlu dikirim', $transactions()->atStage('to_ship')->count(), 'transactions.index', ['status' => 'to_ship']],
                    default => ['Belum dibayar', $transactions()->atStage('unpaid')->count(), 'transactions.index', ['status' => 'unpaid']],
                },
                [$user->isCustomer() ? 'Total belanja' : 'Nilai penjualan', Format::rupiah($transactions()->where('payment_status', 'paid')->sum('final_price')), 'transactions.index'],
            ],
            'monthly' => $statistics->monthly($user),
            'byCategory' => $statistics->byCategory($user),
            'pendingOffers' => $waiting->take(5),
            'latestTransactions' => $transactions()->with('product')->latest('id')->take(5)->get(),
        ]);
    }
}
