<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Services\SalesStatistics;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrelovedCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_only_available_products(): void
    {
        Product::factory()->create(['name' => 'Sepeda Lipat']);
        Product::factory()->create(['name' => 'Kompor Gas', 'status' => 'sold']);

        $this->get('/')->assertOk()->assertSee('Sepeda Lipat')->assertDontSee('Kompor Gas');
    }

    public function test_catalog_filters_and_sorting(): void
    {
        $music = Category::factory()->create(['slug' => 'musik']);
        Product::factory()->for($music)->create(['name' => 'Gitar', 'price' => 500000]);
        Product::factory()->create(['name' => 'Payung', 'price' => 20000, 'condition' => 'fair']);

        $this->get('/?category=musik')->assertSee('Gitar')->assertDontSee('Payung');
        $this->get('/?max=100000')->assertSee('Payung')->assertDontSee('Gitar');
        $this->get('/?condition=good')->assertSee('Gitar')->assertDontSee('Payung');
        $this->get('/?sort=cheapest')->assertSeeInOrder(['Payung', 'Gitar']);
        $this->get('/?sort=priciest')->assertSeeInOrder(['Gitar', 'Payung']);
    }

    public function test_guest_returns_to_the_product_after_login(): void
    {
        $product = Product::factory()->create();
        $customer = User::factory()->create();

        $this->get("/barang/{$product->id}")->assertSee('Masuk untuk menawar');
        $this->get("/barang/{$product->id}/tawar")->assertRedirect('/login');
        $this->post('/login', ['email' => $customer->email, 'password' => 'password'])->assertRedirect("/barang/{$product->id}/tawar");
        $this->get("/barang/{$product->id}")->assertSee('Kirim tawaran');
    }

    public function test_seller_page_is_only_for_sellers(): void
    {
        $this->get('/penjual/'.Product::factory()->create()->owner_id)->assertOk();
        $this->get('/penjual/'.User::factory()->create()->id)->assertNotFound();
    }

    public function test_statistics_count_only_paid_transactions_of_the_user(): void
    {
        $mine = Transaction::factory()->paid()->create(['final_price' => 100000]);
        Transaction::factory()->paid()->create(['final_price' => 900000]);
        Transaction::factory()->create();

        $monthly = app(SalesStatistics::class)->monthly($mine->owner);
        $this->assertCount(6, $monthly);
        $this->assertSame(100000.0, $monthly->last());
        $this->assertSame(1, app(SalesStatistics::class)->byCategory($mine->owner)->sum());
    }

    public function test_dashboard_opens_for_every_role(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (User::ROLES as $role) {
            $this->actingAs(User::where('role', $role)->first())->get('/dashboard')->assertOk()->assertSee('chart-monthly');
        }
    }
}
