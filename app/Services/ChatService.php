<?php

namespace App\Services;

use App\Models\Message;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/** Percakapan antara pembeli dan penjual tentang satu barang. */
class ChatService
{
    /**
     * Pembeli boleh memulai chat dengan penjual. Penjual hanya boleh membalas
     * pembeli yang sudah mengirim pesan atau tawaran pada barang itu.
     */
    public function canTalk(User $user, Product $product, User $other): bool
    {
        if ($user->isCustomer()) {
            return $product->owner_id === $other->id;
        }

        return $product->owner_id === $user->id && $other->isCustomer()
            && ($product->messages()->where('sender_id', $other->id)->exists()
                || $product->offers()->where('customer_id', $other->id)->exists());
    }

    public function between(Product $product, User $a, User $b): Builder
    {
        return Message::where('product_id', $product->id)->where(fn ($query) => $query
            ->where(fn ($w) => $w->where('sender_id', $a->id)->where('receiver_id', $b->id))
            ->orWhere(fn ($w) => $w->where('sender_id', $b->id)->where('receiver_id', $a->id)));
    }

    /** Tandai pesan masuk pada percakapan ini sudah dibaca. */
    public function markRead(Product $product, User $reader, User $other): void
    {
        Message::where('product_id', $product->id)->where('sender_id', $other->id)
            ->where('receiver_id', $reader->id)->whereNull('read_at')->update(['read_at' => now()]);
    }

    /** Daftar percakapan: pesan terakhir, lawan bicara, dan jumlah yang belum dibaca. */
    public function conversations(User $user): Collection
    {
        return Message::with('product.primaryImage', 'sender', 'receiver')
            ->where(fn ($query) => $query->where('sender_id', $user->id)->orWhere('receiver_id', $user->id))
            ->latest('id')->get()
            ->groupBy(fn ($m) => $m->product_id.'-'.($m->sender_id === $user->id ? $m->receiver_id : $m->sender_id))
            ->map(fn ($messages) => (object) [
                'last' => $messages->first(),
                'product' => $messages->first()->product,
                'other' => $messages->first()->sender_id === $user->id ? $messages->first()->receiver : $messages->first()->sender,
                'unread' => $messages->where('receiver_id', $user->id)->whereNull('read_at')->count(),
            ])->values();
    }
}
