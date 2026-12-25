<?php

namespace Tests\Feature;

use App\Models\Offer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrelovedUiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('role', 'admin')->first());
    }

    public function test_every_page_opens(): void
    {
        $pages = ['/dashboard', '/products', '/categories', '/offers', '/transactions', '/reviews',
            '/products/'.Product::first()->id, '/offers/'.Offer::whereNotNull('parent_offer_id')->first()->id, '/transactions/'.Transaction::first()->id];

        foreach ($pages as $page) {
            $this->get($page)->assertOk()->assertSee('PRELOVED MARKET');
        }
    }

    public function test_product_list_can_be_searched_and_filtered(): void
    {
        $this->get('/products?q=thinkpad')->assertSee('Laptop ThinkPad X260')->assertDontSee('Jaket Denim');
        $this->get('/products?status=reserved')->assertSee('Monitor LG 22 Inci')->assertDontSee('Laptop ThinkPad X260');
        $this->get('/products?q=tidakada')->assertSee('Tidak ada barang yang cocok.');
    }

    public function test_offer_page_shows_the_negotiation_in_order(): void
    {
        $counter = Offer::whereNotNull('parent_offer_id')->first();

        $this->get("/offers/{$counter->id}")->assertSeeInOrder(['Rp250.000', 'Rp290.000']);
    }
}
