<?php

namespace App\Policies;

use App\Models\Transaction;
use App\Models\User;

class TransactionPolicy
{
    public function view(User $user, Transaction $transaction): bool
    {
        return $user->isAdmin() || in_array($user->id, [$transaction->customer_id, $transaction->owner_id], true);
    }

    /** Pembeli mengunggah bukti transfer. */
    public function pay(User $user, Transaction $transaction): bool
    {
        return $transaction->customer_id === $user->id && $transaction->stage() === 'unpaid';
    }

    public function viewProof(User $user, Transaction $transaction): bool
    {
        return $transaction->payment_proof !== null && ($user->isAdmin() || $transaction->customer_id === $user->id);
    }

    /** Admin memeriksa bukti transfer. */
    public function verify(User $user, Transaction $transaction): bool
    {
        return $user->isAdmin() && $transaction->stage() === 'waiting_verification';
    }

    /** Batal hanya selama belum ada bukti transfer, supaya uang yang sudah dikirim tidak hilang jejak. */
    public function cancel(User $user, Transaction $transaction): bool
    {
        return $transaction->stage() === 'unpaid' && $this->view($user, $transaction);
    }

    public function ship(User $user, Transaction $transaction): bool
    {
        return $transaction->owner_id === $user->id && $transaction->stage() === 'to_ship';
    }

    public function receive(User $user, Transaction $transaction): bool
    {
        return $transaction->customer_id === $user->id && $transaction->stage() === 'shipped';
    }

    /** Satu ulasan dari pembeli setelah barang diterima. */
    public function review(User $user, Transaction $transaction): bool
    {
        return $transaction->customer_id === $user->id && $transaction->stage() === 'completed' && ! $transaction->review()->exists();
    }

    /** Refund hanya oleh admin dan hanya sebelum barang diterima. */
    public function refund(User $user, Transaction $transaction): bool
    {
        return $user->isAdmin() && in_array($transaction->stage(), ['to_ship', 'shipped'], true);
    }
}
