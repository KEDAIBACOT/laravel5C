<?php

namespace Tests\Feature;

use App\Models\Offer;
use App\Models\Transaction;
use App\Models\User;
use App\Services\OfferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrelovedPaymentTest extends TestCase
{
    use RefreshDatabase;

    private Transaction $transaction;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->transaction = app(OfferService::class)->accept(Offer::factory()->create());
        $this->admin = User::factory()->admin()->create();
    }

    private function url(string $action): string
    {
        return "/transactions/{$this->transaction->id}/{$action}";
    }

    private function upload()
    {
        return $this->actingAs($this->transaction->customer)->post($this->url('proof'), [
            'shipping_address' => 'Jl. A. Yani Km. 33, Banjarbaru',
            'proof' => UploadedFile::fake()->image('bukti.png'),
        ]);
    }

    public function test_payment_shipping_and_receipt_flow(): void
    {
        $this->upload()->assertSessionHasNoErrors();
        $this->assertSame('waiting_verification', $this->transaction->fresh()->stage());

        $this->actingAs($this->admin)->patch($this->url('approve'))->assertSessionHasNoErrors();
        $this->assertSame('to_ship', $this->transaction->fresh()->stage());
        $this->assertSame('sold', $this->transaction->product->fresh()->status);

        $this->actingAs($this->transaction->owner)->patch($this->url('ship'), ['courier' => 'JNE', 'tracking_number' => 'ABC123'])->assertSessionHasNoErrors();
        $this->actingAs($this->transaction->customer)->get("/transactions/{$this->transaction->id}")->assertSee('ABC123');
        $this->patch($this->url('receive'))->assertSessionHasNoErrors();
        $this->assertSame('completed', $this->transaction->fresh()->stage());

        $this->actingAs($this->admin)->patch($this->url('refund'))->assertForbidden();
    }

    public function test_proof_is_private(): void
    {
        $this->upload();

        $this->get($this->url('proof'))->assertOk();
        $this->actingAs($this->admin)->get($this->url('proof'))->assertOk();
        $this->actingAs($this->transaction->owner)->get($this->url('proof'))->assertForbidden();
        $this->actingAs(User::factory()->create())->get($this->url('proof'))->assertForbidden();
    }

    public function test_rejected_proof_can_be_uploaded_again(): void
    {
        $this->upload();
        $path = $this->transaction->fresh()->payment_proof;

        $this->actingAs($this->admin)->patch($this->url('reject-proof'), [])->assertSessionHasErrors('note');
        $this->patch($this->url('reject-proof'), ['note' => 'Nominal kurang'])->assertSessionHasNoErrors();
        Storage::disk('local')->assertMissing($path);
        $this->actingAs($this->transaction->customer)->get("/transactions/{$this->transaction->id}")->assertSee('Nominal kurang');
        $this->upload()->assertSessionHasNoErrors();
    }

    public function test_each_step_is_limited_to_the_right_person_and_stage(): void
    {
        $this->actingAs($this->transaction->owner)->patch($this->url('ship'), ['courier' => 'JNE', 'tracking_number' => '1'])->assertForbidden();
        $this->actingAs($this->admin)->patch($this->url('approve'))->assertForbidden();
        $this->upload();
        $this->patch($this->url('approve'))->assertForbidden();
        $this->patch($this->url('fail'))->assertForbidden();
    }

    public function test_scheduler_skips_uploaded_proof_and_completes_old_shipments(): void
    {
        $this->upload();
        Transaction::query()->toBase()->update(['updated_at' => now()->subDays(5)]);
        $this->artisan('preloved:expire-transactions');
        $this->assertSame('waiting_verification', $this->transaction->fresh()->stage());

        $shipped = Transaction::factory()->paid()->create(['shipped_at' => now()->subDays(8)]);
        $recent = Transaction::factory()->paid()->create(['shipped_at' => now()->subDay()]);
        $this->artisan('preloved:complete-shipments');
        $this->assertSame('completed', $shipped->fresh()->stage());
        $this->assertSame('shipped', $recent->fresh()->stage());
    }

    public function test_stage_filter_matches_the_stage_label(): void
    {
        $this->upload();
        Transaction::factory()->create();
        Transaction::factory()->paid()->create();
        Transaction::factory()->paid()->create(['shipped_at' => now()]);
        Transaction::factory()->paid()->create(['shipped_at' => now(), 'received_at' => now()]);
        Transaction::factory()->create(['payment_status' => 'failed']);
        Transaction::factory()->create(['payment_status' => 'refunded']);

        foreach (Transaction::STAGES as $stage) {
            $this->assertSame($stage, Transaction::atStage($stage)->sole()->stage());
        }
    }
}
