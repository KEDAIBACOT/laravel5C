<?php

namespace Tests\Feature;

use App\Models\Offer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Services\OfferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrelovedAuthReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_login(): void
    {
        foreach (['/dashboard', '/products', '/transactions', '/users', '/reports'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_login_logout_and_rate_limit(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
        }
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_registration_never_creates_an_admin(): void
    {
        $form = ['name' => 'Baru', 'email' => 'baru@example.com', 'phone' => '081234567890', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'];

        $this->post('/register', $form + ['role' => 'admin'])->assertSessionHasErrors('role');
        $this->post('/register', $form + ['role' => 'owner'])->assertRedirect('/dashboard');
        $this->assertTrue(User::sole()->isOwner());
    }

    public function test_only_admin_manages_users_and_categories(): void
    {
        foreach ([User::factory()->create(), User::factory()->owner()->create()] as $user) {
            $this->actingAs($user)->get('/users')->assertForbidden();
            $this->actingAs($user)->get('/categories')->assertForbidden();
        }

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/users')->assertOk();
        $this->delete("/users/{$admin->id}")->assertSessionHasErrors('user');
        $this->put("/users/{$admin->id}", ['name' => 'A', 'email' => $admin->email, 'role' => 'customer'])->assertSessionHasErrors('role');
        $this->delete('/users/'.Product::factory()->create()->owner_id)->assertSessionHasErrors('user');
    }

    public function test_users_only_reach_their_own_data(): void
    {
        $transaction = Transaction::factory()->create();
        $stranger = User::factory()->owner()->create();

        $this->actingAs($stranger);
        $this->get("/transactions/{$transaction->id}")->assertForbidden();
        $this->get("/transactions/{$transaction->id}/invoice")->assertForbidden();
        $this->get("/offers/{$transaction->offer_id}")->assertForbidden();
        $this->get("/products/{$transaction->product_id}/edit")->assertForbidden();
        $this->put("/products/{$transaction->product_id}", [])->assertForbidden();
        $this->get('/transactions')->assertDontSee($transaction->code());

        $this->actingAs($transaction->customer)->get('/transactions')->assertSee($transaction->code());
        $this->patch("/transactions/{$transaction->id}/approve")->assertForbidden();
    }

    public function test_owner_cannot_sell_on_behalf_of_someone_else(): void
    {
        $owner = User::factory()->owner()->create();
        $product = Product::factory()->make();

        $this->actingAs($owner)->post('/products', ['owner_id' => $product->owner_id] + $product->only('category_id', 'name', 'description', 'condition') + ['price' => 200000])->assertSessionHasNoErrors();
        $this->assertSame($owner->id, Product::sole()->owner_id);

        $this->actingAs(User::factory()->create())->get('/products/create')->assertForbidden();
    }

    public function test_only_the_party_whose_turn_it_is_may_answer(): void
    {
        $offer = Offer::factory()->create();
        $owner = $offer->product->owner;

        $this->actingAs($offer->customer)->patch("/offers/{$offer->id}/accept")->assertForbidden();
        $this->actingAs($owner)->patch("/offers/{$offer->id}/cancel")->assertForbidden();

        $counter = app(OfferService::class)->counter($offer, 180000);
        $this->actingAs($owner)->patch("/offers/{$counter->id}/accept")->assertForbidden();
        $this->actingAs($offer->customer)->patch("/offers/{$counter->id}/accept")->assertRedirect();
    }

    public function test_pdf_reports_are_generated(): void
    {
        $transaction = Transaction::factory()->paid()->create();
        $this->actingAs($transaction->owner);

        foreach (['/reports/transactions', '/reports/products', "/transactions/{$transaction->id}/invoice"] as $url) {
            $response = $this->get($url)->assertOk()->assertHeader('content-type', 'application/pdf');
            $this->assertStringStartsWith('%PDF', $response->getContent());
        }
        $this->get('/reports/transactions?from=2026-02-01&to=2026-01-01')->assertSessionHasErrors('to');
        $this->actingAs($transaction->customer)->get('/reports')->assertForbidden();
    }

    public function test_scheduler_expires_old_offers_and_unpaid_transactions(): void
    {
        $old = Offer::factory()->create(['created_at' => now()->subDays(4)]);
        $new = Offer::factory()->create();
        $transaction = app(OfferService::class)->accept(Offer::factory()->create());
        Transaction::whereKey($transaction->id)->toBase()->update(['updated_at' => now()->subHours(49)]);

        $this->artisan('preloved:expire-offers')->assertSuccessful();
        $this->artisan('preloved:expire-transactions')->assertSuccessful();

        $this->assertSame('cancelled', $old->fresh()->status);
        $this->assertSame('pending', $new->fresh()->status);
        $this->assertSame('failed', $transaction->fresh()->payment_status);
        $this->assertSame('available', $transaction->product->fresh()->status);
    }

    public function test_password_change_needs_the_current_password(): void
    {
        $user = User::factory()->create();
        $new = ['password' => 'barubaru1', 'password_confirmation' => 'barubaru1'];

        $this->actingAs($user)->put('/profile/password', $new + ['current_password' => 'salah'])->assertSessionHasErrors('current_password');
        $this->put('/profile/password', $new + ['current_password' => 'password'])->assertSessionHasNoErrors();
        $this->assertTrue(\Hash::check('barubaru1', $user->fresh()->password));
    }
}
