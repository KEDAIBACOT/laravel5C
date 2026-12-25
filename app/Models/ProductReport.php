<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Laporan pengguna tentang barang yang melanggar. */
class ProductReport extends Model
{
    public const REASONS = ['prohibited', 'counterfeit', 'misleading', 'spam', 'other'];

    public const STATUSES = ['open', 'upheld', 'dismissed'];

    protected $guarded = [];

    protected $attributes = ['status' => 'open'];

    protected function casts(): array
    {
        return ['handled_at' => 'datetime'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
