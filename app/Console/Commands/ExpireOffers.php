<?php

namespace App\Console\Commands;

use App\Models\Offer;
use App\Services\OfferService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('preloved:expire-offers')]
#[Description('Batalkan tawaran yang tidak dijawab sampai batas waktu')]
class ExpireOffers extends Command
{
    public function handle(OfferService $service): int
    {
        $expired = Offer::where('status', 'pending')
            ->where('created_at', '<', now()->subDays(config('preloved.offer_expires_days')))
            ->get();
        $expired->each(fn ($offer) => $service->expire($offer));

        $this->info("{$expired->count()} tawaran dibatalkan.");

        return self::SUCCESS;
    }
}
