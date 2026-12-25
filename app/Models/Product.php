<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory;

    public const CONDITIONS = ['like_new', 'good', 'fair'];

    public const STATUSES = ['available', 'reserved', 'sold'];

    protected $guarded = [];

    protected $attributes = ['status' => 'available'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'hidden_at' => 'datetime'];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /** Barang yang tampil di katalog publik. */
    public function scopeListed(Builder $query): Builder
    {
        return $query->where('status', 'available')->whereNull('hidden_at');
    }

    /** Pembeli yang menyimpan barang ini di wishlist. */
    public function savedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlists');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(ProductReport::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    /** Disembunyikan admin karena melanggar ketentuan. */
    public function isHidden(): bool
    {
        return $this->hidden_at !== null;
    }

    /** Data yang boleh dilihat pengguna: admin melihat semua, lainnya hanya miliknya. */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isAdmin() ? $query : $query->where('owner_id', $user->id);
    }
}
