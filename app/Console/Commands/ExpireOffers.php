<?php

namespace App\Console\Commands;

use App\Models\Offer;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('preloved:expire-offers')]
#[Description('Batalkan tawaran yang tidak dijawab sampai batas waktu')]
class ExpireOffers extends Command
{
    public function handle(): int
    {
        $count = Offer::where('status', 'pending')
            ->where('created_at', '<', now()->subDays(config('preloved.offer_expires_days')))
            ->update(['status' => 'cancelled']);

        $this->info("{$count} tawaran dibatalkan.");

        return self::SUCCESS;
    }
}
