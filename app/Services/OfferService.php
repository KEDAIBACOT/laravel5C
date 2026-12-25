<?php

namespace App\Services;

use App\Models\Offer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Aturan tawar-menawar: ajukan, balas, setujui, tolak, batalkan.
 */
class OfferService
{
    public function __construct(private Notifier $notifier) {}

    public function submit(Product $product, User $customer, float $price, ?string $message = null): Offer
    {
        return DB::transaction(function () use ($product, $customer, $price, $message) {
            $product = $this->lockAvailableProduct($product->id);

            if ($customer->id === $product->owner_id) {
                $this->fail('Anda tidak dapat menawar barang sendiri.');
            }

            if ($product->offers()->where('customer_id', $customer->id)->where('status', 'pending')->exists()) {
                $this->fail('Masih ada tawaran yang berjalan untuk barang ini.');
            }

            $this->ensurePriceIsValid($product, $price);

            $offer = $product->offers()->create([
                'customer_id' => $customer->id,
                'offered_price' => $price,
                'message' => $message,
            ]);
            $this->notifier->offerReceived($offer);

            return $offer;
        });
    }

    /** Balas tawaran dengan harga lain. Tawaran lama tetap tersimpan sebagai riwayat. */
    public function counter(Offer $offer, float $price, ?string $message = null): Offer
    {
        return DB::transaction(function () use ($offer, $price, $message) {
            $product = $this->lockAvailableProduct($offer->product_id);
            $offer = $this->lockPendingOffer($offer);
            $this->ensurePriceIsValid($product, $price);

            $offer->update(['status' => 'countered']);

            $counter = $offer->counters()->create([
                'product_id' => $offer->product_id,
                'customer_id' => $offer->customer_id,
                'offered_price' => $price,
                'message' => $message,
            ]);
            $this->notifier->offerReceived($counter);

            return $counter;
        });
    }

    /** Setujui tawaran: buat transaksi, pesan barangnya, dan tutup tawaran lain. */
    public function accept(Offer $offer): Transaction
    {
        return DB::transaction(function () use ($offer) {
            $product = $this->lockAvailableProduct($offer->product_id);
            $offer = $this->lockPendingOffer($offer);

            $offer->update(['status' => 'accepted']);
            $product->update(['status' => 'reserved']);
            foreach ($product->offers()->where('status', 'pending')->get() as $other) {
                $other->update(['status' => 'rejected']);
                $this->notifier->offerClosed($other, 'ditutup karena barang sudah dipesan pembeli lain');
            }

            $transaction = Transaction::create([
                'offer_id' => $offer->id,
                'product_id' => $product->id,
                'customer_id' => $offer->customer_id,
                'owner_id' => $product->owner_id,
                'final_price' => $offer->offered_price,
                'commission' => PayoutService::commissionFor((float) $offer->offered_price),
            ]);
            $this->notifier->transactionCreated($transaction);

            return $transaction;
        });
    }

    public function reject(Offer $offer): void
    {
        DB::transaction(function () use ($offer) {
            $offer = $this->lockPendingOffer($offer);
            $offer->update(['status' => 'rejected']);
            $this->notifier->offerClosed($offer, 'ditolak');
        });
    }

    public function cancel(Offer $offer): void
    {
        DB::transaction(function () use ($offer) {
            $offer = $this->lockPendingOffer($offer);
            $offer->update(['status' => 'cancelled']);
            $this->notifier->offerWithdrawn($offer);
        });
    }

    /** Dibatalkan sistem karena tidak dijawab sampai batas waktu. */
    public function expire(Offer $offer): void
    {
        DB::transaction(function () use ($offer) {
            $offer = $this->lockPendingOffer($offer);
            $offer->update(['status' => 'cancelled']);
            $this->notifier->offerClosed($offer, 'berakhir karena tidak dijawab');
        });
    }

    private function lockAvailableProduct(int $id): Product
    {
        $product = Product::lockForUpdate()->findOrFail($id);

        if ($product->isHidden()) {
            $this->fail('Barang ini sedang disembunyikan oleh admin.');
        }

        if (! $product->isAvailable()) {
            $this->fail('Barang ini sudah dipesan atau terjual.');
        }

        return $product;
    }

    private function lockPendingOffer(Offer $offer): Offer
    {
        $offer = Offer::lockForUpdate()->findOrFail($offer->id);

        if (! $offer->isPending()) {
            $this->fail('Tawaran ini sudah dijawab.');
        }

        return $offer;
    }

    private function ensurePriceIsValid(Product $product, float $price): void
    {
        if ($price < 1000 || $price > (float) $product->price) {
            $this->fail('Harga tawaran minimal Rp1.000 dan tidak boleh melebihi harga barang.');
        }
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['offered_price' => $message]);
    }
}
