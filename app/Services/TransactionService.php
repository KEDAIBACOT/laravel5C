<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Perjalanan transaksi: bukti transfer, verifikasi, pengiriman, diterima, atau refund.
 */
class TransactionService
{
    public function submitProof(Transaction $transaction, string $path, string $address): Transaction
    {
        return $this->move($transaction, ['unpaid'], [
            'payment_proof' => $path,
            'proof_uploaded_at' => now(),
            'payment_note' => null,
            'shipping_address' => $address,
        ]);
    }

    /** Bukti ditolak: pembeli dapat mengunggah ulang, batas waktu pembayaran dihitung ulang. */
    public function rejectProof(Transaction $transaction, string $note): Transaction
    {
        return $this->move($transaction, ['waiting_verification'], [
            'payment_proof' => null,
            'proof_uploaded_at' => null,
            'payment_note' => $note,
        ]);
    }

    public function markPaid(Transaction $transaction): Transaction
    {
        return $this->move($transaction, ['waiting_verification'], ['payment_status' => 'paid', 'paid_at' => now()], 'sold');
    }

    /** Pembayaran gagal atau dibatalkan: barang dijual kembali. */
    public function markFailed(Transaction $transaction): Transaction
    {
        return $this->move($transaction, ['unpaid'], ['payment_status' => 'failed'], 'available');
    }

    public function ship(Transaction $transaction, string $courier, string $trackingNumber): Transaction
    {
        return $this->move($transaction, ['to_ship'], [
            'courier' => $courier,
            'tracking_number' => $trackingNumber,
            'shipped_at' => now(),
        ]);
    }

    public function receive(Transaction $transaction): Transaction
    {
        return $this->move($transaction, ['shipped'], ['received_at' => now()]);
    }

    /** Dana dikembalikan: barang dijual kembali. */
    public function refund(Transaction $transaction): Transaction
    {
        return $this->move($transaction, ['to_ship', 'shipped'], ['payment_status' => 'refunded'], 'available');
    }

    /** Ubah transaksi hanya jika tahapnya masih sesuai, dengan baris terkunci. */
    private function move(Transaction $transaction, array $from, array $changes, ?string $productStatus = null): Transaction
    {
        return DB::transaction(function () use ($transaction, $from, $changes, $productStatus) {
            $transaction = Transaction::lockForUpdate()->findOrFail($transaction->id);

            if (! in_array($transaction->stage(), $from, true)) {
                throw ValidationException::withMessages(['payment_status' => 'Status transaksi ini sudah berubah.']);
            }

            $transaction->update($changes);

            if ($productStatus) {
                $transaction->product()->update(['status' => $productStatus]);
            }

            return $transaction;
        });
    }
}
