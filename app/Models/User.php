<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

#[Fillable(['name', 'email', 'password', 'phone', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLES = ['admin', 'owner', 'customer'];

    protected $attributes = ['role' => 'customer'];

    /** Barang yang dijual (sebagai owner). */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'owner_id');
    }

    /** Tawaran yang diajukan (sebagai customer). */
    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class, 'customer_id');
    }

    /** Transaksi pembelian (sebagai customer). */
    public function purchases(): HasMany
    {
        return $this->hasMany(Transaction::class, 'customer_id');
    }

    /** Transaksi penjualan (sebagai owner). */
    public function sales(): HasMany
    {
        return $this->hasMany(Transaction::class, 'owner_id');
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function writtenReviews(): HasMany
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function receivedReviews(): HasMany
    {
        return $this->hasMany(Review::class, 'reviewee_id');
    }

    /** Tawaran yang sedang menunggu jawaban dari pengguna ini. */
    public function offersAwaitingReply(): Collection
    {
        return Offer::visibleTo($this)->where('status', 'pending')
            ->with('product', 'customer', 'parent')->latest('id')->get()
            ->filter(fn (Offer $offer) => $this->isAdmin() || $offer->responderId() === $this->id)
            ->values();
    }

    public function bankAccount(): HasOne
    {
        return $this->hasOne(BankAccount::class, 'owner_id');
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(Payout::class, 'owner_id');
    }

    public function wishlist(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps();
    }

    public function unreadMessageCount(): int
    {
        return $this->receivedMessages()->whereNull('read_at')->count();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
