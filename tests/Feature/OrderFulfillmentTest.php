<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\DurationUnit;
use App\Enums\OrderStatus;
use App\Mail\OrderAccessGrantedMail;
use App\Models\Account;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderFulfillmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class OrderFulfillmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_confirmation_assigns_account_and_sends_email(): void
    {
        Mail::fake();

        $product = Product::factory()->create();
        $product->slots()->delete();
        $slot = $product->slots()->create([
            'duration_value' => 1,
            'duration_unit' => DurationUnit::Days,
            'price' => 700,
            'sort_order' => 1,
        ]);

        $account = Account::factory()->create([
            'product_id' => $product->id,
            'username' => 'unlock_account_1',
            'password' => 'Secret123!',
            'status' => AccountStatus::Available,
        ]);

        $order = Order::factory()->create([
            'product_id' => $product->id,
            'product_slot_id' => $slot->id,
            'period' => 'slot_' . $slot->id,
            'period_label' => $slot->label(),
            'period_duration_value' => $slot->duration_value,
            'period_duration_unit' => $slot->duration_unit,
            'period_duration_hours' => $slot->estimatedHours(),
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

        $product = Product::factory()->create();
        $product->slots()->delete();
        $slot = $product->slots()->create([
            'duration_value' => 36,
            'duration_unit' => DurationUnit::Hours,
            'price' => 700,
            'sort_order' => 1,
        ]);

        $account = Account::factory()->create([
            'product_id' => $product->id,
            'status' => AccountStatus::Available,
        ]);

        $order = Order::factory()->create([
            'product_id' => $product->id,
            'product_slot_id' => $slot->id,
            'period' => 'slot_' . $slot->id,
            'period_label' => $slot->label(),
            'period_duration_value' => $slot->duration_value,
            'period_duration_unit' => $slot->duration_unit,
            'period_duration_hours' => $slot->estimatedHours(),
            'amount' => 700,
            'status' => OrderStatus::Pending,
        ]);

        $this->assertSame('36 часов', $order->fresh()->periodLabel());
        $this->assertSame(36, $order->fresh()->periodDurationValue());

        $slot->update(['duration_value' => 72]);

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

    public function test_payment_confirmation_supports_month_slots(): void
    {
        Mail::fake();

        $product = Product::factory()->create();
        $product->slots()->delete();
        $slot = $product->slots()->create([
            'duration_value' => 2,
            'duration_unit' => DurationUnit::Months,
            'price' => 1800,
            'sort_order' => 1,
        ]);

        $account = Account::factory()->create([
            'product_id' => $product->id,
            'status' => AccountStatus::Available,
        ]);

        $order = Order::factory()->create([
            'product_id' => $product->id,
            'product_slot_id' => $slot->id,
            'period' => 'slot_' . $slot->id,
            'period_label' => $slot->label(),
            'period_duration_value' => $slot->duration_value,
            'period_duration_unit' => $slot->duration_unit,
            'period_duration_hours' => $slot->estimatedHours(),
            'amount' => 1800,
            'status' => OrderStatus::Pending,
        ]);

        $frozenNow = Carbon::parse('2026-01-31 10:00:00');
        $this->travelTo($frozenNow);

        app(OrderFulfillmentService::class)->confirmPayment($order);

        $order->refresh();
        $account->refresh();

        $this->assertSame($account->id, $order->account_id);
        $this->assertTrue($account->expires_at->equalTo($frozenNow->copy()->addMonthsNoOverflow(2)));
        $this->assertTrue($order->access_expires_at->equalTo($frozenNow->copy()->addMonthsNoOverflow(2)));

        $this->travelBack();
    }

    public function test_payment_confirmation_can_assign_selected_account_manually(): void
    {
        Mail::fake();

        $product = Product::factory()->create();
        $product->slots()->delete();
        $slot = $product->slots()->create([
            'duration_value' => 24,
            'duration_unit' => DurationUnit::Hours,
            'price' => 650,
            'sort_order' => 1,
        ]);

        $firstAccount = Account::factory()->create([
            'product_id' => $product->id,
            'username' => 'auto_candidate',
            'status' => AccountStatus::Available,
        ]);

        $selectedAccount = Account::factory()->create([
            'product_id' => $product->id,
            'username' => 'manual_choice',
            'status' => AccountStatus::Available,
        ]);

        $order = Order::factory()->create([
            'product_id' => $product->id,
            'product_slot_id' => $slot->id,
            'period' => 'slot_' . $slot->id,
            'period_label' => $slot->label(),
            'period_duration_value' => $slot->duration_value,
            'period_duration_unit' => $slot->duration_unit,
            'period_duration_hours' => $slot->estimatedHours(),
            'amount' => 650,
            'status' => OrderStatus::Pending,
        ]);

        app(OrderFulfillmentService::class)->confirmPayment($order, $selectedAccount);

        $order->refresh();
        $firstAccount->refresh();
        $selectedAccount->refresh();

        $this->assertSame($selectedAccount->id, $order->account_id);
        $this->assertSame(AccountStatus::Available, $firstAccount->status);
        $this->assertSame(AccountStatus::Assigned, $selectedAccount->status);
        $this->assertSame($order->id, $selectedAccount->assigned_to_order_id);
    }

    public function test_payment_confirmation_rejects_manual_account_from_another_product(): void
    {
        Mail::fake();

        $product = Product::factory()->create();
        $product->slots()->delete();
        $slot = $product->slots()->create([
            'duration_value' => 24,
            'duration_unit' => DurationUnit::Hours,
            'price' => 650,
            'sort_order' => 1,
        ]);

        $otherProduct = Product::factory()->create();
        $otherAccount = Account::factory()->create([
            'product_id' => $otherProduct->id,
            'status' => AccountStatus::Available,
        ]);

        $order = Order::factory()->create([
            'product_id' => $product->id,
            'product_slot_id' => $slot->id,
            'period' => 'slot_' . $slot->id,
            'period_label' => $slot->label(),
            'period_duration_value' => $slot->duration_value,
            'period_duration_unit' => $slot->duration_unit,
            'period_duration_hours' => $slot->estimatedHours(),
            'amount' => 650,
            'status' => OrderStatus::Pending,
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Выбранный аккаунт не относится к этому товару.');

        app(OrderFulfillmentService::class)->confirmPayment($order, $otherAccount);
    }
}
