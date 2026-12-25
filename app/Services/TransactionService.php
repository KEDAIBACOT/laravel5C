<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Perubahan status pembayaran beserta dampaknya pada status barang.
 */
class TransactionService
{
    public function markPaid(Transaction $transaction): Transaction
    {
        return $this->move($transaction, 'unpaid', ['payment_status' => 'paid', 'paid_at' => now()], 'sold');
    }

    /** Pembayaran gagal atau dibatalkan: barang dijual kembali. */
    public function markFailed(Transaction $transaction): Transaction
    {
        return $this->move($transaction, 'unpaid', ['payment_status' => 'failed'], 'available');
    }

    /** Dana dikembalikan: barang dijual kembali. */
    public function refund(Transaction $transaction): Transaction
    {
        return $this->move($transaction, 'paid', ['payment_status' => 'refunded'], 'available');
    }

    private function move(Transaction $transaction, string $from, array $changes, string $productStatus): Transaction
    {
        return DB::transaction(function () use ($transaction, $from, $changes, $productStatus) {
            $transaction = Transaction::lockForUpdate()->findOrFail($transaction->id);

            if ($transaction->payment_status !== $from) {
                throw ValidationException::withMessages([
                    'payment_status' => 'Status pembayaran transaksi ini sudah berubah.',
                ]);
            }

            $transaction->update($changes);
            $transaction->product()->update(['status' => $productStatus]);

            return $transaction;
        });
    }
}
