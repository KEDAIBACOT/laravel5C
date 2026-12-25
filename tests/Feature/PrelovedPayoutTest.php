<?php

namespace Tests\Feature;

use App\Models\Offer;
use App\Models\Payout;
use App\Models\Transaction;
use App\Models\User;
use App\Services\OfferService;
use App\Services\PayoutService;
use App\Support\Csv;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrelovedPayoutTest extends TestCase
{
    use RefreshDatabase;

    private function ownerWithSale(): User
    {
        $owner = Transaction::factory()->paid()->create(['final_price' => 200000, 'commission' => 10000, 'shipped_at' => now(), 'received_at' => now()])->owner;
        $owner->bankAccount()->create(['bank_name' => 'Bank Contoh', 'account_number' => '0012345', 'account_holder' => 'Penjual']);

        return $owner;
    }

    public function test_commission_is_saved_when_an_offer_is_accepted(): void
    {
        $transaction = app(OfferService::class)->accept(Offer::factory()->create(['offered_price' => 150000]));
        config(['preloved.commission_percent' => 50]);

        $this->assertSame('7500.00', $transaction->fresh()->commission);
    }

    public function test_only_completed_transactions_can_be_withdrawn(): void
    {
        $transaction = Transaction::factory()->paid()->create(['final_price' => 100000, 'commission' => 5000]);
        $service = app(PayoutService::class);

        $this->assertSame([0.0, 95000.0], [$service->balance($transaction->owner)['available'], $service->balance($transaction->owner)['held']]);
        $transaction->update(['shipped_at' => now(), 'received_at' => now()]);
        $this->assertSame(95000.0, $service->balance($transaction->owner)['available']);
    }

    public function test_payout_request_rules(): void
    {
        $owner = $this->ownerWithSale();
        $this->actingAs($owner);

        $this->post('/payouts', ['amount' => 190001])->assertSessionHasErrors('amount');
        $this->post('/payouts', ['amount' => 5000])->assertSessionHasErrors('amount');
        $this->post('/payouts', ['amount' => 100000])->assertSessionHasNoErrors();
        $this->post('/payouts', ['amount' => 50000])->assertSessionHasErrors('amount');
        $this->assertSame(90000.0, app(PayoutService::class)->balance($owner)['available']);

        $this->actingAs(User::factory()->owner()->create())->post('/payouts', ['amount' => 10000])->assertSessionHasErrors('amount');
        $this->actingAs(User::factory()->create())->get('/payouts')->assertForbidden();
    }

    public function test_admin_processes_a_payout_once(): void
    {
        $owner = $this->ownerWithSale();
        $service = app(PayoutService::class);
        $payout = $service->request($owner, 100000);
        $admin = User::factory()->admin()->create();

        $this->actingAs($owner)->patch("/payouts/{$payout->id}/transfer")->assertForbidden();
        $this->actingAs($admin)->patch("/payouts/{$payout->id}/decline", ['note' => 'Rekening salah'])->assertSessionHasNoErrors();
        $this->assertSame(190000.0, $service->balance($owner)['available']);
        $this->patch("/payouts/{$payout->id}/transfer")->assertSessionHasErrors('amount');

        $second = $service->request($owner, 190000);
        $this->patch("/payouts/{$second->id}/transfer")->assertSessionHasNoErrors();
        $this->assertSame(0.0, $service->balance($owner)['available']);
        $this->get('/payouts')->assertOk()->assertSee('Rp10.000');
    }

    public function test_csv_export_only_contains_own_data(): void
    {
        $owner = $this->ownerWithSale();
        $other = Transaction::factory()->paid()->create();
        app(PayoutService::class)->request($owner, 50000);

        $csv = $this->actingAs($owner)->get('/reports/transactions.csv')->assertOk()->streamedContent();
        $this->assertStringContainsString($owner->sales()->sole()->code(), $csv);
        $this->assertStringNotContainsString($other->code(), $csv);
        $this->assertStringContainsString("'0012345", $this->get('/payouts/export')->streamedContent());
        $this->assertSame(1, Payout::count());
    }

    public function test_csv_cells_cannot_become_formulas(): void
    {
        $this->assertSame("'=1+1", Csv::safe('=1+1'));
        $this->assertSame('Kursi', Csv::safe('Kursi'));
        $this->assertSame(-5, Csv::safe(-5));
    }
}
