<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Enums\ProductPeriod;
use App\Models\Account;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LicenseCheckTest extends TestCase
{
    use RefreshDatabase;

    public function test_license_check_returns_active_for_valid_account(): void
    {
        $product = Product::factory()->create([
            'name' => 'UnlockTool Xiaomi',
        ]);

        $order = Order::factory()->create([
            'product_id' => $product->id,
            'customer_email' => 'client@example.com',
            'status' => OrderStatus::Completed,
            'period' => ProductPeriod::Hours24,
            'access_expires_at' => now()->addDay(),
        ]);

        $account = Account::factory()->create([
            'product_id' => $product->id,
            'username' => 'unlocktool_demo',
            'password' => 'DemoPass123!',
            'status' => AccountStatus::Assigned,
            'assigned_to_order_id' => $order->id,
            'expires_at' => now()->addDay(),
        ]);

        $order->update(['account_id' => $account->id]);

        $response = $this->getJson('/api/license/check?username=unlocktool_demo&password=DemoPass123!&email=client@example.com');

        $response
            ->assertOk()
            ->assertJson([
                'active' => true,
                'product' => 'UnlockTool Xiaomi',
            ]);
    }
}
