<?php

namespace Tests\Feature;

use App\Models\Offer;
use App\Models\Product;
use App\Models\ProductReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrelovedModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_saves_and_removes_a_product(): void
    {
        $product = Product::factory()->create(['name' => 'Radio Antik']);
        $this->actingAs(User::factory()->create());

        $this->post("/wishlist/{$product->id}");
        $this->get('/wishlist')->assertSee('Radio Antik');
        $this->get("/barang/{$product->id}")->assertSee('Hapus dari wishlist');
        $this->post("/wishlist/{$product->id}");
        $this->assertDatabaseCount('wishlists', 0);

        $this->actingAs($product->owner)->post("/wishlist/{$product->id}")->assertForbidden();
    }

    public function test_reporting_rules(): void
    {
        $product = Product::factory()->create();
        $url = "/products/{$product->id}/report";

        $this->actingAs($product->owner)->post($url, ['reason' => 'spam'])->assertForbidden();
        $this->actingAs(User::factory()->create())->post($url, ['reason' => 'other'])->assertSessionHasErrors('description');
        $this->post($url, ['reason' => 'spam']);
        $this->post($url, ['reason' => 'counterfeit']);
        $this->assertDatabaseCount('product_reports', 1);
        $this->get('/product-reports')->assertForbidden();
    }

    public function test_upheld_report_hides_the_product_and_closes_its_offers(): void
    {
        $offer = Offer::factory()->create();
        $product = $offer->product;
        foreach ([0, 1] as $i) {
            $reports[$i] = $product->reports()->create(['reporter_id' => User::factory()->create()->id, 'reason' => 'counterfeit']);
        }
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->patch("/product-reports/{$reports[0]->id}/uphold")->assertRedirect();

        $this->assertSame('cancelled', $offer->fresh()->status);
        $this->assertSame(0, ProductReport::where('status', 'open')->count());
        $this->actingAs($offer->customer)->get("/barang/{$product->id}")->assertNotFound();
        $this->post("/products/{$product->id}/offers", ['offered_price' => 100000])->assertForbidden();
        $this->get('/')->assertDontSee($product->name);
        $this->actingAs($product->owner)->get("/products/{$product->id}")->assertSee('Barang palsu');

        $this->patch("/products/{$product->id}/restore")->assertForbidden();
        $this->actingAs($admin)->patch("/products/{$product->id}/restore");
        $this->get("/barang/{$product->id}")->assertOk();
    }

    public function test_dismissed_report_keeps_the_product_listed(): void
    {
        $product = Product::factory()->create();
        $report = $product->reports()->create(['reporter_id' => User::factory()->create()->id, 'reason' => 'spam']);

        $this->actingAs(User::factory()->admin()->create())->patch("/product-reports/{$report->id}/dismiss");

        $this->assertSame('dismissed', $report->fresh()->status);
        $this->assertFalse($product->fresh()->isHidden());
        $this->get('/product-reports')->assertOk()->assertSee('Tidak terbukti');
    }
}
