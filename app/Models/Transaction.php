<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    use HasFactory;

    public const PAYMENT_STATUSES = ['unpaid', 'paid', 'failed', 'refunded'];

    protected $guarded = [];

    protected $attributes = [
        'payment_method' => 'transfer_bank',
        'payment_status' => 'unpaid',
    ];

    protected function casts(): array
    {
        return [
            'final_price' => 'decimal:2',
            'paid_at' => 'datetime',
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

    /** Nomor transaksi yang ditampilkan ke pengguna, misalnya TRX-00012. */
    public function code(): string
    {
        return 'TRX-'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }
}
