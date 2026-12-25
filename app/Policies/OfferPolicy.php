<?php

namespace App\Policies;

use App\Models\Offer;
use App\Models\User;

class OfferPolicy
{
    public function view(User $user, Offer $offer): bool
    {
        return $user->isAdmin() || in_array($user->id, [$offer->customer_id, $offer->product->owner_id], true);
    }

    /** Setujui, tolak, atau balas: hanya pihak yang sedang mendapat giliran. */
    public function respond(User $user, Offer $offer): bool
    {
        return $offer->isPending() && $offer->responderId() === $user->id;
    }

    /** Tarik kembali: hanya pengirim tawaran. */
    public function cancel(User $user, Offer $offer): bool
    {
        return $offer->isPending() && $offer->proposerId() === $user->id;
    }
}
