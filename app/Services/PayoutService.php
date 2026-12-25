<?php

namespace App\Services;

use App\Models\Payout;
use App\Models\Transaction;
use App\Models\User;
use App\Support\Format;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Komisi platform, saldo penjual, dan pencairannya. */
class PayoutService
{
    public function __construct(private Notifier $notifier) {}

    public static function commissionFor(float $price): float
    {
        return round($price * config('preloved.commission_percent') / 100);
    }

    /**
     * Saldo berasal dari transaksi yang selesai (barang sudah diterima),
     * dikurangi komisi dan pencairan yang diminta atau sudah ditransfer.
     *
     * @return array{earned: float, held: float, withdrawn: float, available: float}
     */
    public function balance(User $owner): array
    {
        $net = fn (string $stage) => (float) $owner->sales()->atStage($stage)->selectRaw('coalesce(sum(final_price - commission), 0) as total')->value('total');
        $earned = $net('completed');
        $withdrawn = (float) $owner->payouts()->where('status', '!=', 'declined')->sum('amount');

        return [
            'earned' => $earned,
            'held' => $net('to_ship') + $net('shipped'),
            'withdrawn' => $withdrawn,
            'available' => $earned - $withdrawn,
        ];
    }

    public function request(User $owner, float $amount): Payout
    {
        return DB::transaction(function () use ($owner, $amount) {
            // Kunci baris penjual supaya dua permintaan bersamaan tidak melebihi saldo.
            $owner = User::lockForUpdate()->findOrFail($owner->id);
            $account = $owner->bankAccount;

            if (! $account) {
                $this->fail('Isi rekening tujuan lebih dulu.');
            }
            if ($owner->payouts()->where('status', 'requested')->exists()) {
                $this->fail('Masih ada permintaan pencairan yang diproses.');
            }
            if ($amount > $this->balance($owner)['available']) {
                $this->fail('Jumlah melebihi saldo yang tersedia ('.Format::rupiah($this->balance($owner)['available']).').');
            }

            $payout = $owner->payouts()->create(['amount' => $amount] + $account->only('bank_name', 'account_number', 'account_holder'));
            $this->notifier->payoutRequested($payout);

            return $payout;
        });
    }

    public function markTransferred(Payout $payout, User $admin): Payout
    {
        return $this->process($payout, $admin, 'transferred');
    }

    public function decline(Payout $payout, User $admin, string $note): Payout
    {
        return $this->process($payout, $admin, 'declined', $note);
    }

    /** Total komisi dari semua transaksi yang selesai. */
    public function platformRevenue(): float
    {
        return (float) Transaction::atStage('completed')->sum('commission');
    }

    private function process(Payout $payout, User $admin, string $status, ?string $note = null): Payout
    {
        return DB::transaction(function () use ($payout, $admin, $status, $note) {
            $payout = Payout::lockForUpdate()->findOrFail($payout->id);
            if ($payout->status !== 'requested') {
                $this->fail('Permintaan ini sudah diproses.');
            }
            $payout->update(['status' => $status, 'note' => $note, 'processed_by' => $admin->id, 'processed_at' => now()]);
            $this->notifier->payoutProcessed($payout);

            return $payout;
        });
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['amount' => $message]);
    }
}
