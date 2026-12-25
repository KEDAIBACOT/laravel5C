<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Permintaan pencairan saldo penjual. Data rekening disalin saat permintaan dibuat. */
class Payout extends Model
{
    public const STATUSES = ['requested', 'transferred', 'declined'];

    protected $guarded = [];

    protected $attributes = ['status' => 'requested'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'processed_at' => 'datetime'];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isAdmin() ? $query : $query->where('owner_id', $user->id);
    }
}
