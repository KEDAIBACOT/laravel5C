<?php

namespace Tests\Feature;

use App\Models\Offer;
use App\Models\Product;
use App\Models\User;
use App\Services\ModerationService;
use App\Services\OfferService;
use App\Services\PayoutService;
use App\Services\TransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrelovedNotificationTest extends TestCase
{
    use RefreshDatabase;

    private function latest(User $user): string
    {
        return $user->notifications()->get()->pluck('data.message')->implode(' | ');
    }

    public function test_every_step_of_a_sale_notifies_the_right_person(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['name' => 'Kamera']);
        [$buyer, $other] = User::factory(2)->create();
        $offers = app(OfferService::class);
        $transactions = app(TransactionService::class);

        $offer = $offers->submit($product, $buyer, 100000);
        $offers->submit($product, $other, 90000);
        $this->assertStringContainsString('Tawaran baru Rp100.000 untuk Kamera.', $this->latest($product->owner));

        $counter = $offers->counter($offer, 150000);
        $this->assertStringContainsString('Penawaran balik Rp150.000', $this->latest($buyer));

        $transaction = $offers->accept($counter);
        $this->assertStringContainsString('Silakan bayar Rp150.000', $this->latest($buyer));
        $this->assertStringContainsString('dipesan pembeli lain', $this->latest($other));

        $transactions->submitProof($transaction, 'a.png', 'Jl. Contoh No. 1');
        $this->assertStringContainsString('perlu diverifikasi', $this->latest($admin));
        $transactions->rejectProof($transaction, 'Buram');
        $this->assertStringContainsString('ditolak: Buram', $this->latest($buyer));
        $transactions->submitProof($transaction, 'b.png', 'Jl. Contoh No. 1');
        $transactions->markPaid($transaction);
        $this->assertStringContainsString('Silakan kirim barangnya', $this->latest($product->owner));
        $transactions->ship($transaction, 'JNE', 'X1');
        $this->assertStringContainsString('resi X1', $this->latest($buyer));
        $transactions->receive($transaction);
        $this->assertStringContainsString('Saldo Anda bertambah', $this->latest($product->owner));

        $product->owner->bankAccount()->create(['bank_name' => 'B', 'account_number' => '12345', 'account_holder' => 'P']);
        $payout = app(PayoutService::class)->request($product->owner, 50000);
        $this->assertStringContainsString('meminta pencairan Rp50.000', $this->latest($admin));
        app(PayoutService::class)->markTransferred($payout, $admin);
        $this->assertStringContainsString('sudah ditransfer', $this->latest($product->owner));
    }

    public function test_price_drop_notifies_only_people_who_saved_the_product(): void
    {
        $product = Product::factory()->create(['price' => 200000]);
        [$fan, $stranger] = User::factory(2)->create();
        $fan->wishlist()->attach($product);
        $form = $product->only('category_id', 'name', 'description', 'condition');

        $this->actingAs($product->owner)->put("/products/{$product->id}", $form + ['price' => 250000])->assertSessionHasNoErrors();
        $this->assertSame(0, $fan->notifications()->count());
        $this->put("/products/{$product->id}", $form + ['price' => 180000]);

        $this->assertStringContainsString('turun dari Rp250.000 menjadi Rp180.000', $this->latest($fan));
        $this->assertSame(0, $stranger->notifications()->count());
    }

    public function test_expired_and_moderated_offers_notify_the_sender(): void
    {
        $old = Offer::factory()->create(['created_at' => now()->subDays(4)]);
        $this->artisan('preloved:expire-offers');
        $this->assertStringContainsString('tidak dijawab', $this->latest($old->customer));

        $offer = Offer::factory()->create();
        $report = $offer->product->reports()->create(['reporter_id' => User::factory()->create()->id, 'reason' => 'spam']);
        app(ModerationService::class)->uphold($report, User::factory()->admin()->create());
        $this->assertStringContainsString('disembunyikan admin', $this->latest($offer->customer));
        $this->assertStringContainsString('Alasan: Spam', $this->latest($offer->product->owner));
    }

    public function test_notification_opens_its_page_and_is_marked_read(): void
    {
        $offer = app(OfferService::class)->submit(Product::factory()->create(), User::factory()->create(), 100000);
        $owner = $offer->product->owner;
        $id = $owner->notifications()->sole()->id;

        $this->actingAs($offer->customer)->get("/notifications/{$id}/open")->assertNotFound();
        $this->actingAs($owner)->get('/notifications')->assertSee('Tawaran baru');
        $this->get("/notifications/{$id}/open")->assertRedirect("/offers/{$offer->id}");
        $this->assertSame(0, $owner->unreadNotifications()->count());

        $this->patch('/notifications/read-all')->assertRedirect();
    }
}
