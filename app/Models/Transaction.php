<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    use HasFactory;

    public const PAYMENT_STATUSES = ['unpaid', 'paid', 'failed', 'refunded'];

    /** Tahap transaksi, diturunkan dari status pembayaran dan pengiriman. */
    public const STAGES = ['unpaid', 'waiting_verification', 'to_ship', 'shipped', 'completed', 'failed', 'refunded'];

    protected $guarded = [];

    protected $attributes = [
        'payment_method' => 'transfer_bank',
        'payment_status' => 'unpaid',
    ];

    protected function casts(): array
    {
        return [
            'final_price' => 'decimal:2',
            'commission' => 'decimal:2',
            'paid_at' => 'datetime',
            'proof_uploaded_at' => 'datetime',
            'shipped_at' => 'datetime',
            'received_at' => 'datetime',
        ];
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function stage(): string
    {
        return match (true) {
            $this->payment_status === 'unpaid' => $this->payment_proof ? 'waiting_verification' : 'unpaid',
            $this->payment_status !== 'paid' => $this->payment_status,
            $this->received_at !== null => 'completed',
            $this->shipped_at !== null => 'shipped',
            default => 'to_ship',
        };
    }

    /** Pasangan query dari stage(). */
    public function scopeAtStage(Builder $query, string $stage): Builder
    {
        return match ($stage) {
            'unpaid' => $query->where('payment_status', 'unpaid')->whereNull('payment_proof'),
            'waiting_verification' => $query->where('payment_status', 'unpaid')->whereNotNull('payment_proof'),
            'to_ship' => $query->where('payment_status', 'paid')->whereNull('shipped_at')->whereNull('received_at'),
            'shipped' => $query->where('payment_status', 'paid')->whereNotNull('shipped_at')->whereNull('received_at'),
            'completed' => $query->where('payment_status', 'paid')->whereNotNull('received_at'),
            default => $query->where('payment_status', $stage),
        };
    }

    /** Nomor transaksi yang ditampilkan ke pengguna, misalnya TRX-00012. */
    public function code(): string
    {
        return 'TRX-'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    /** Data yang boleh dilihat pengguna: admin melihat semua, lainnya hanya miliknya. */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isAdmin() ? $query : $query->where(fn ($w) => $w
            ->where('customer_id', $user->id)
            ->orWhere('owner_id', $user->id));
    }
}
