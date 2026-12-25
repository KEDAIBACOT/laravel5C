<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Collection;

/** Angka untuk grafik dashboard. Hanya transaksi lunas yang dihitung. */
class SalesStatistics
{
    /** Nilai transaksi per bulan, bulan kosong tetap bernilai 0. */
    public function monthly(User $user, int $months = 6): Collection
    {
        $start = now()->startOfMonth()->subMonths($months - 1);
        $totals = Transaction::visibleTo($user)
            ->where('payment_status', 'paid')->where('paid_at', '>=', $start)
            ->get(['paid_at', 'final_price'])
            ->groupBy(fn ($t) => $t->paid_at->format('Y-m'))
            ->map(fn ($group) => (float) $group->sum('final_price'));

        return collect(range(0, $months - 1))->mapWithKeys(function ($i) use ($start, $totals) {
            $month = $start->copy()->addMonths($i);

            return [$month->translatedFormat('M Y') => $totals->get($month->format('Y-m'), 0.0)];
        });
    }

    /** Jumlah barang terjual per kategori, terbanyak lebih dulu. */
    public function byCategory(User $user): Collection
    {
        return Transaction::visibleTo($user)->where('payment_status', 'paid')
            ->with('product.category')->get()
            ->countBy(fn ($t) => $t->product->category->name)
            ->sortDesc();
    }
}
