<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Enums\ProductPeriod;
use App\Mail\OrderAccessGrantedMail;
use App\Models\Account;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderFulfillmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderFulfillmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_confirmation_assigns_account_and_sends_email(): void
    {
        Mail::fake();

        $product = Product::factory()->create([
            'price_24_hours' => 700,
        ]);

        $account = Account::factory()->create([
            'product_id' => $product->id,
            'username' => 'unlock_account_1',
            'password' => 'Secret123!',
            'status' => AccountStatus::Available,
        ]);

        $order = Order::factory()->create([
            'product_id' => $product->id,
            'period' => ProductPeriod::Hours24,
            'amount' => 700,
            'status' => OrderStatus::Pending,
        ]);

        app(OrderFulfillmentService::class)->confirmPayment($order);

        $order->refresh();
        $account->refresh();

        $this->assertSame(OrderStatus::Completed, $order->status);
        $this->assertSame($account->id, $order->account_id);
        $this->assertSame(AccountStatus::Assigned, $account->status);
        $this->assertSame($order->id, $account->assigned_to_order_id);
        $this->assertNotNull($account->expires_at);

        Mail::assertSent(OrderAccessGrantedMail::class, fn (OrderAccessGrantedMail $mail): bool => $mail->order->is($order));
    }

    public function test_payment_confirmation_uses_order_duration_snapshot_even_if_product_duration_changes(): void
    {
        Mail::fake();

        $product = Product::factory()->create([
            'duration_24_hours' => 36,
            'price_24_hours' => 700,
        ]);

        $account = Account::factory()->create([
            'product_id' => $product->id,
            'status' => AccountStatus::Available,
        ]);

        $order = Order::factory()->create([
            'product_id' => $product->id,
            'period' => ProductPeriod::Hours24,
            'amount' => 700,
            'status' => OrderStatus::Pending,
        ]);

        $this->assertSame('36 часов', $order->fresh()->periodLabel());
        $this->assertSame(36, $order->fresh()->periodDurationHours());

        $product->update(['duration_24_hours' => 72]);

        $frozenNow = Carbon::parse('2026-03-16 12:00:00');
        $this->travelTo($frozenNow);

        app(OrderFulfillmentService::class)->confirmPayment($order);

        $order->refresh();
        $account->refresh();

        $this->assertSame($account->id, $order->account_id);
        $this->assertTrue($account->expires_at->equalTo($frozenNow->copy()->addHours(36)));
        $this->assertTrue($order->access_expires_at->equalTo($frozenNow->copy()->addHours(36)));

        $this->travelBack();
    }
}
