<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isOwner();
    }

    /** Ubah dan hapus: admin atau pemilik barang. */
    public function manage(User $user, Product $product): bool
    {
        return $user->isAdmin() || $product->owner_id === $user->id;
    }

    /** Hanya pembeli yang boleh menawar. */
    public function offer(User $user, Product $product): bool
    {
        return $user->isCustomer() && $product->isAvailable() && ! $product->isHidden();
    }

    public function report(User $user, Product $product): bool
    {
        return ! $user->isAdmin() && $product->owner_id !== $user->id;
    }
}
