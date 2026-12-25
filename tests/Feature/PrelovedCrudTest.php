<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrelovedCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    private function form(array $override = []): array
    {
        return $override + [
            'owner_id' => User::factory()->owner()->create()->id,
            'category_id' => Category::factory()->create()->id,
            'name' => 'Kamera Lama',
            'description' => 'Masih berfungsi.',
            'price' => 500000,
            'condition' => 'good',
        ];
    }

    public function test_category_can_be_created_updated_and_deleted(): void
    {
        $this->post('/categories', ['name' => 'Alat Musik'])->assertRedirect('/categories');
        $this->post('/categories', ['name' => 'alat musik'])->assertSessionHasErrors('slug');

        $category = Category::where('slug', 'alat-musik')->firstOrFail();
        $this->put("/categories/{$category->id}", ['name' => 'Musik'])->assertRedirect();
        $this->assertSame('musik', $category->fresh()->slug);

        $product = Product::factory()->for($category)->create();
        $this->delete("/categories/{$category->id}")->assertSessionHasErrors('category');
        $product->delete();
        $this->delete("/categories/{$category->id}")->assertSessionHasNoErrors();
        $this->assertModelMissing($category);
    }

    public function test_product_photos_are_stored_replaced_and_deleted(): void
    {
        Storage::fake('public');
        $form = $this->form();

        $this->post('/products', $form + ['images' => [UploadedFile::fake()->image('a.png'), UploadedFile::fake()->image('b.png')]])->assertSessionHasNoErrors();
        $product = Product::sole();
        [$first, $second] = $product->images()->orderBy('id')->get();
        $this->assertTrue($first->is_primary);

        $this->put("/products/{$product->id}", ['name' => 'Kamera Analog', 'remove_images' => [$first->id]] + $form)->assertSessionHasNoErrors();
        $this->assertSame('Kamera Analog', $product->fresh()->name);
        $this->assertTrue($second->fresh()->is_primary);
        Storage::disk('public')->assertMissing($first->path);

        $this->delete("/products/{$product->id}")->assertRedirect('/products');
        Storage::disk('public')->assertMissing($second->path);
    }

    public function test_product_input_is_validated_in_indonesian(): void
    {
        $this->post('/products', $this->form(['name' => '', 'price' => 10, 'owner_id' => User::factory()->create()->id]))
            ->assertSessionHasErrors(['name' => 'Nama wajib diisi.', 'price', 'owner_id']);
        $this->post('/products', $this->form() + ['images' => [UploadedFile::fake()->create('virus.php', 10)]])->assertSessionHasErrors('images.0');
    }

    public function test_reserved_product_is_locked(): void
    {
        $product = Product::factory()->create(['status' => 'reserved']);

        $this->put("/products/{$product->id}", $this->form())->assertSessionHasErrors('product');
        $transaction = Transaction::factory()->create();
        $this->delete("/products/{$transaction->product_id}")->assertSessionHasErrors('product');
    }

    public function test_full_offer_flow_until_paid(): void
    {
        $product = Product::factory()->create();
        $customer = User::factory()->create();

        $this->actingAs($customer)->post("/products/{$product->id}/offers", ['offered_price' => 100000])->assertSessionHasNoErrors();
        $this->post("/products/{$product->id}/offers", ['offered_price' => 110000])->assertSessionHasErrors('offered_price');

        $offer = Offer::sole();
        $this->actingAs($product->owner)->post("/offers/{$offer->id}/counter", ['offered_price' => 170000, 'message' => 'Segini ya']);
        $counter = $offer->counters()->sole();
        $this->get("/offers/{$counter->id}")->assertSee('Giliran pembeli menjawab');

        $this->actingAs($customer)->patch("/offers/{$counter->id}/accept");
        $transaction = Transaction::sole();
        $this->assertSame('170000.00', $transaction->final_price);

        $this->actingAs(User::factory()->admin()->create())->patch("/transactions/{$transaction->id}/pay");
        $this->assertSame('sold', $product->fresh()->status);
        $this->assertNotNull($transaction->fresh()->paid_at);
        $this->patch("/transactions/{$transaction->id}/pay")->assertSessionHasErrors('payment_status');
    }

    public function test_offer_can_be_rejected_or_cancelled(): void
    {
        [$a, $b] = Offer::factory(2)->create();

        $this->actingAs($a->product->owner)->patch("/offers/{$a->id}/reject");
        $this->actingAs($b->customer)->patch("/offers/{$b->id}/cancel");

        $this->assertSame('rejected', $a->fresh()->status);
        $this->assertSame('cancelled', $b->fresh()->status);
    }
}
