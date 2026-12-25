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

    /** Admin sebagai perantara mencatat pembayaran dan refund. */
    public function verify(User $user, Transaction $transaction): bool
    {
        return $user->isAdmin();
    }

    /** Selama belum dibayar, semua pihak boleh membatalkan. */
    public function cancel(User $user, Transaction $transaction): bool
    {
        return $transaction->payment_status === 'unpaid' && $this->view($user, $transaction);
    }
}
