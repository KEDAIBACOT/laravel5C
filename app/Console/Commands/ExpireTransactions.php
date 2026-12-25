<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('preloved:expire-transactions')]
#[Description('Gagalkan transaksi yang belum dibayar sampai batas waktu dan jual kembali barangnya')]
class ExpireTransactions extends Command
{
    public function handle(TransactionService $service): int
    {
        $expired = Transaction::where('payment_status', 'unpaid')
            ->where('created_at', '<', now()->subHours(config('preloved.payment_expires_hours')))
            ->get();
        $expired->each(fn ($transaction) => $service->markFailed($transaction));

        $this->info("{$expired->count()} transaksi digagalkan.");

        return self::SUCCESS;
    }
}
