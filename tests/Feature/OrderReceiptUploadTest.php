<?php

namespace Tests\Feature;

use App\Enums\DurationUnit;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderReceiptUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_upload_payment_receipt_from_order_page(): void
    {
        Storage::fake('public');

        $product = Product::factory()->create();
        $slot = $product->slots()->firstOrCreate(
            ['sort_order' => 1],
            ['duration_value' => 24, 'duration_unit' => DurationUnit::Hours, 'price' => 700]
        );

        $order = Order::factory()->create([
            'product_id' => $product->id,
            'product_slot_id' => $slot->id,
            'period' => 'slot_' . $slot->id,
            'period_label' => $slot->label(),
            'period_duration_value' => $slot->duration_value,
            'period_duration_unit' => $slot->duration_unit,
            'period_duration_hours' => $slot->estimatedHours(),
            'status' => OrderStatus::Pending,
            'payment_receipt_path' => null,
            'payment_receipt_uploaded_at' => null,
        ]);

        $response = $this->post(route('orders.upload-receipt', $order->public_id), [
            'payment_receipt' => UploadedFile::fake()->image('receipt.jpg'),
        ]);

        $response
            ->assertRedirect(route('orders.show', $order->public_id))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Чек загружен. Теперь можно дождаться подтверждения оплаты.');

        $order->refresh();

        $this->assertNotNull($order->payment_receipt_path);
        $this->assertNotNull($order->payment_receipt_uploaded_at);
        Storage::disk('public')->assertExists($order->payment_receipt_path);
    }

    public function test_uploading_new_receipt_replaces_old_file(): void
    {
        Storage::fake('public');

        $product = Product::factory()->create();
        $slot = $product->slots()->firstOrCreate(
            ['sort_order' => 1],
            ['duration_value' => 24, 'duration_unit' => DurationUnit::Hours, 'price' => 700]
        );

        $oldPath = UploadedFile::fake()->image('old-receipt.jpg')->store('payment-receipts', 'public');

        $order = Order::factory()->create([
            'product_id' => $product->id,
            'product_slot_id' => $slot->id,
            'period' => 'slot_' . $slot->id,
            'period_label' => $slot->label(),
            'period_duration_value' => $slot->duration_value,
            'period_duration_unit' => $slot->duration_unit,
            'period_duration_hours' => $slot->estimatedHours(),
            'status' => OrderStatus::Pending,
            'payment_receipt_path' => $oldPath,
            'payment_receipt_uploaded_at' => now()->subMinute(),
        ]);

        $this->post(route('orders.upload-receipt', $order->public_id), [
            'payment_receipt' => UploadedFile::fake()->create('receipt.pdf', 300, 'application/pdf'),
        ])->assertRedirect(route('orders.show', $order->public_id));

        $order->refresh();

        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($order->payment_receipt_path);
        $this->assertStringEndsWith('.pdf', $order->payment_receipt_path);
    }
}
