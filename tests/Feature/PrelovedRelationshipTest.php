<?php

namespace Tests\Feature;

use App\Models\Offer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Services\OfferService;
use App\Services\TransactionService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PrelovedRelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_fills_every_table_with_consistent_statuses(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['users', 'categories', 'products', 'offers', 'transactions', 'messages', 'reviews'] as $table) {
            $this->assertGreaterThan(0, \DB::table($table)->count(), $table);
        }
        $this->assertDatabaseCount('categories', 5);
        foreach (Transaction::with('product')->get() as $t) {
            $this->assertSame(['unpaid' => 'reserved', 'paid' => 'sold', 'refunded' => 'available'][$t->payment_status], $t->product->status);
        }
    }

    public function test_relationships_follow_the_erd(): void
    {
        $t = Transaction::factory()->paid()->create();
        $review = $t->review()->create(['reviewer_id' => $t->customer_id, 'reviewee_id' => $t->owner_id, 'rating' => 5]);
        $message = $t->product->messages()->create(['sender_id' => $t->customer_id, 'receiver_id' => $t->owner_id, 'body' => 'Halo']);
        $image = $t->product->images()->create(['path' => 'a.jpg', 'is_primary' => true]);

        $this->assertTrue($t->owner->products->contains($t->product));
        $this->assertTrue($t->product->category->products->contains($t->product));
        $this->assertTrue($t->customer->offers->contains($t->offer));
        $this->assertTrue($t->offer->transaction->is($t));
        $this->assertTrue($t->product->transactions->contains($t));
        $this->assertTrue($t->customer->purchases->contains($t));
        $this->assertTrue($t->owner->sales->contains($t));
        $this->assertTrue($t->customer->writtenReviews->contains($review));
        $this->assertTrue($t->owner->receivedReviews->contains($review));
        $this->assertTrue($t->customer->sentMessages->contains($message));
        $this->assertTrue($t->owner->receivedMessages->contains($message));
        $this->assertTrue($t->product->primaryImage->is($image));
    }

    public function test_counter_offers_alternate_and_keep_history(): void
    {
        $service = app(OfferService::class);
        $product = Product::factory()->create();
        $customer = User::factory()->create();

        $first = $service->submit($product, $customer, 100000);
        $second = $service->counter($first, 180000);
        $third = $service->counter($second, 150000);

        $this->assertSame([$first->id, $second->id, $third->id], $second->thread()->pluck('id')->all());
        $this->assertSame($product->owner_id, $first->responderId());
        $this->assertSame($customer->id, $second->fresh()->responderId());
        $this->assertSame($product->owner_id, $third->fresh()->responderId());
        $this->assertSame('countered', $first->fresh()->status);
    }

    public function test_accepting_an_offer_reserves_the_product_and_closes_other_offers(): void
    {
        $product = Product::factory()->create();
        $offer = Offer::factory()->for($product)->create();
        $other = Offer::factory()->for($product)->create();

        $transaction = app(OfferService::class)->accept($offer);

        $this->assertSame('150000.00', $transaction->final_price);
        $this->assertSame('reserved', $product->fresh()->status);
        $this->assertSame('rejected', $other->fresh()->status);

        $this->expectException(ValidationException::class);
        app(OfferService::class)->accept($other->fresh());
    }

    public function test_payment_changes_the_product_status(): void
    {
        $service = app(TransactionService::class);
        $transaction = app(OfferService::class)->accept(Offer::factory()->create());

        $service->submitProof($transaction, 'bukti.png', 'Jl. Contoh No. 1');
        $service->markPaid($transaction);
        $this->assertSame('sold', $transaction->product->fresh()->status);

        $service->refund($transaction);
        $this->assertSame('available', $transaction->product->fresh()->status);

        $this->expectException(ValidationException::class);
        $service->markPaid($transaction);
    }

    public function test_product_with_a_transaction_cannot_be_deleted(): void
    {
        $transaction = Transaction::factory()->create();

        $this->expectException(QueryException::class);
        $transaction->product->delete();
    }

    public function test_invalid_offers_are_refused(): void
    {
        $product = Product::factory()->create();
        $service = app(OfferService::class);
        $refused = 0;

        foreach ([[$product->owner, 100000], [User::factory()->create(), 999999], [User::factory()->create(), 10]] as [$user, $price]) {
            try {
                $service->submit($product, $user, $price);
            } catch (ValidationException) {
                $refused++;
            }
        }

        $this->assertSame(3, $refused);
    }
}
