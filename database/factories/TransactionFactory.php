<?php

namespace Database\Factories;

use App\Models\Offer;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'offer_id' => Offer::factory()->state(['status' => 'accepted']),
            'product_id' => fn (array $a) => Offer::find($a['offer_id'])->product_id,
            'customer_id' => fn (array $a) => Offer::find($a['offer_id'])->customer_id,
            'owner_id' => fn (array $a) => Offer::find($a['offer_id'])->product->owner_id,
            'final_price' => fn (array $a) => Offer::find($a['offer_id'])->offered_price,
        ];
    }

    public function paid(): static
    {
        return $this->state(['payment_status' => 'paid', 'paid_at' => now()]);
    }
}
