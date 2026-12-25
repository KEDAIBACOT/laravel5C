<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\Offer;
use App\Models\Product;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrelovedChatReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_and_seller_can_chat_about_a_product(): void
    {
        $product = Product::factory()->create();
        $buyer = User::factory()->create();

        $this->actingAs($buyer)->post("/messages/{$product->id}/{$product->owner_id}", ['body' => 'Masih ada?'])->assertRedirect();
        $this->assertSame(1, $product->owner->unreadMessageCount());

        $this->actingAs($product->owner)->get('/messages')->assertSee('Masih ada?')->assertSee('1 baru');
        $this->get("/messages/{$product->id}/{$buyer->id}")->assertSee('Masih ada?');
        $this->assertSame(0, $product->owner->unreadMessageCount());
        $this->post("/messages/{$product->id}/{$buyer->id}", ['body' => 'Masih, Kak'])->assertRedirect();

        $first = Message::oldest('id')->first();
        $this->actingAs($buyer)->get("/messages/{$product->id}/{$product->owner_id}?partial=1&after={$first->id}")
            ->assertSee('Masih, Kak')->assertDontSee('Masih ada?');
    }

    public function test_chat_is_closed_to_unrelated_people(): void
    {
        $product = Product::factory()->create();
        $buyer = User::factory()->create();
        $otherOwner = User::factory()->owner()->create();

        // Penjual tidak boleh menghubungi pembeli yang belum pernah bertanya atau menawar.
        $this->actingAs($product->owner)->get("/messages/{$product->id}/{$buyer->id}")->assertForbidden();
        $this->actingAs($otherOwner)->get("/messages/{$product->id}/{$buyer->id}")->assertForbidden();
        $this->actingAs($buyer)->post("/messages/{$product->id}/{$otherOwner->id}", ['body' => 'Halo'])->assertForbidden();

        Offer::factory()->for($product)->create(['customer_id' => $buyer->id]);
        $this->actingAs($product->owner)->get("/messages/{$product->id}/{$buyer->id}")->assertOk();
    }

    public function test_message_content_is_escaped(): void
    {
        $product = Product::factory()->create();
        $this->actingAs(User::factory()->create())->post("/messages/{$product->id}/{$product->owner_id}", ['body' => '<script>alert(1)</script>']);

        $this->get("/messages/{$product->id}/{$product->owner_id}")->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_buyer_reviews_once_after_receiving_the_item(): void
    {
        $transaction = Transaction::factory()->paid()->create(['shipped_at' => now()]);
        $url = "/transactions/{$transaction->id}/review";

        $this->actingAs($transaction->customer)->post($url, ['rating' => 5])->assertForbidden();
        $transaction->update(['received_at' => now()]);
        $this->actingAs($transaction->owner)->post($url, ['rating' => 5])->assertForbidden();
        $this->actingAs($transaction->customer)->post($url, ['rating' => 6])->assertSessionHasErrors('rating');
        $this->post($url, ['rating' => 4, 'comment' => 'Sesuai foto'])->assertSessionHasNoErrors();
        $this->post($url, ['rating' => 1])->assertForbidden();

        $this->assertSame($transaction->owner_id, Review::sole()->reviewee_id);
        $this->get("/penjual/{$transaction->owner_id}")->assertSee('Sesuai foto')->assertSee('4,0');
    }

    public function test_only_admin_can_delete_a_review(): void
    {
        $t = Transaction::factory()->paid()->create();
        $review = $t->review()->create(['reviewer_id' => $t->customer_id, 'reviewee_id' => $t->owner_id, 'rating' => 1]);

        $this->actingAs($t->owner)->delete("/reviews/{$review->id}")->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->delete("/reviews/{$review->id}")->assertRedirect();
        $this->assertModelMissing($review);
    }
}
