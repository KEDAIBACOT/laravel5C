<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('preloved:complete-shipments')]
#[Description('Selesaikan transaksi yang sudah lama dikirim tetapi belum dikonfirmasi pembeli')]
class CompleteShipments extends Command
{
    public function handle(TransactionService $service): int
    {
        $shipped = Transaction::atStage('shipped')
            ->where('shipped_at', '<', now()->subDays(config('preloved.auto_receive_days')))
            ->get();
        $shipped->each(fn ($transaction) => $service->receive($transaction));

        $this->info("{$shipped->count()} transaksi diselesaikan.");

        return self::SUCCESS;
    }
}
