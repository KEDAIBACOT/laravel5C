<?php

namespace App\Services;

use App\Models\Offer;
use App\Models\Payout;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\MarketNotification;
use App\Support\Format;
use Illuminate\Support\Facades\Notification;

/** Semua kalimat dan penerima notifikasi ada di sini. */
class Notifier
{
    public function offerReceived(Offer $offer): void
    {
        $text = $offer->parent_offer_id ? 'Penawaran balik' : 'Tawaran baru';
        $this->send(User::find($offer->responderId()), "{$text} ".Format::rupiah($offer->offered_price)." untuk {$offer->product->name}.", $this->offerPath($offer));
    }

    public function offerClosed(Offer $offer, string $reason): void
    {
        $this->send(User::find($offer->proposerId()), "Tawaran Anda untuk {$offer->product->name} {$reason}.", $this->offerPath($offer));
    }

    public function offerWithdrawn(Offer $offer): void
    {
        $this->send(User::find($offer->responderId()), "Tawaran untuk {$offer->product->name} ditarik oleh pengirimnya.", $this->offerPath($offer));
    }

    /** Setelah tawaran disetujui: beri tahu pembeli dan penjual. */
    public function transactionCreated(Transaction $t): void
    {
        $this->toBuyer($t, "Tawaran disepakati untuk {$t->product->name}. Silakan bayar ".Format::rupiah($t->final_price).'.');
        $this->toSeller($t, "{$t->product->name} disepakati ".Format::rupiah($t->final_price).'. Menunggu pembayaran.');
    }

    public function proofUploaded(Transaction $t): void
    {
        $this->send(User::where('role', 'admin')->get(), "Bukti transfer {$t->code()} perlu diverifikasi.", $this->transactionPath($t));
    }

    public function proofRejected(Transaction $t): void
    {
        $this->toBuyer($t, "Bukti transfer {$t->code()} ditolak: {$t->payment_note}");
    }

    public function paid(Transaction $t): void
    {
        $this->toBuyer($t, "Pembayaran {$t->code()} disetujui.");
        $this->toSeller($t, "Pembayaran {$t->product->name} sudah masuk. Silakan kirim barangnya.");
    }

    public function shipped(Transaction $t): void
    {
        $this->toBuyer($t, "{$t->product->name} dikirim lewat {$t->courier}, resi {$t->tracking_number}.");
    }

    public function received(Transaction $t): void
    {
        $this->toSeller($t, "{$t->product->name} sudah diterima pembeli. Saldo Anda bertambah.");
    }

    public function failed(Transaction $t): void
    {
        $this->toBuyer($t, "Transaksi {$t->code()} dibatalkan.");
        $this->toSeller($t, "Transaksi {$t->code()} dibatalkan. {$t->product->name} tersedia kembali.");
    }

    public function refunded(Transaction $t): void
    {
        $this->toBuyer($t, "Dana {$t->code()} dikembalikan.");
        $this->toSeller($t, "Dana {$t->code()} dikembalikan ke pembeli. {$t->product->name} tersedia kembali.");
    }

    public function priceDropped(Product $product, float $oldPrice): void
    {
        $this->send($product->savedBy, "Harga {$product->name} turun dari ".Format::rupiah($oldPrice).' menjadi '.Format::rupiah($product->price).'.', "/barang/{$product->id}");
    }

    public function productHidden(Product $product): void
    {
        $this->send($product->owner, "{$product->name} disembunyikan admin. Alasan: {$product->hidden_reason}.", "/products/{$product->id}");
    }

    public function payoutRequested(Payout $payout): void
    {
        $this->send(User::where('role', 'admin')->get(), "{$payout->owner->name} meminta pencairan ".Format::rupiah($payout->amount).'.', '/payouts');
    }

    public function payoutProcessed(Payout $payout): void
    {
        $result = $payout->status === 'transferred' ? 'sudah ditransfer' : "ditolak: {$payout->note}";
        $this->send($payout->owner, 'Pencairan '.Format::rupiah($payout->amount)." {$result}.", '/payouts');
    }

    private function toBuyer(Transaction $t, string $message): void
    {
        $this->send($t->customer, $message, $this->transactionPath($t));
    }

    private function toSeller(Transaction $t, string $message): void
    {
        $this->send($t->owner, $message, $this->transactionPath($t));
    }

    private function offerPath(Offer $offer): string
    {
        return "/offers/{$offer->id}";
    }

    private function transactionPath(Transaction $t): string
    {
        return "/transactions/{$t->id}";
    }

    private function send($users, string $message, string $path): void
    {
        Notification::send($users, new MarketNotification($message, $path));
    }
}
