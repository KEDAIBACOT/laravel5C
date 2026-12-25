<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

class Offer extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'countered', 'accepted', 'rejected', 'cancelled'];

    protected $guarded = [];

    protected $attributes = ['status' => 'pending'];

    protected function casts(): array
    {
        return ['offered_price' => 'decimal:2'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_offer_id');
    }

    public function counters(): HasMany
    {
        return $this->hasMany(self::class, 'parent_offer_id');
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Tawaran pertama selalu dari customer, lalu tiap balasan bergantian.
     */
    public function isFromOwner(): bool
    {
        return $this->parent !== null && ! $this->parent->isFromOwner();
    }

    /** Pengguna yang mengirim tawaran ini. */
    public function proposerId(): int
    {
        return $this->isFromOwner() ? $this->product->owner_id : $this->customer_id;
    }

    /** Pengguna yang berhak menjawab tawaran ini. */
    public function responderId(): int
    {
        return $this->isFromOwner() ? $this->customer_id : $this->product->owner_id;
    }

    /**
     * Riwayat negosiasi dari tawaran pertama sampai yang terakhir.
     *
     * @return Collection<int, self>
     */
    public function thread(): Collection
    {
        $root = $this;
        while ($root->parent) {
            $root = $root->parent;
        }

        $thread = collect();
        for ($offer = $root; $offer; $offer = $offer->counters()->oldest('id')->first()) {
            $thread->push($offer);
        }

        return $thread;
    }

    /** Data yang boleh dilihat pengguna: admin melihat semua, lainnya hanya miliknya. */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isAdmin() ? $query : $query->where(fn ($w) => $w
            ->where('customer_id', $user->id)
            ->orWhereRelation('product', 'owner_id', $user->id));
    }
}
