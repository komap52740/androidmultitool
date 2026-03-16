<?php

namespace Database\Factories;

use App\Enums\DurationUnit;
use App\Enums\OrderStatus;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'product_slot_id' => null,
            'public_id' => (string) Str::ulid(),
            'order_number' => 'UR-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'period' => 'legacy',
            'period_label' => '24 часа',
            'period_duration_value' => 24,
            'period_duration_unit' => DurationUnit::Hours,
            'period_duration_hours' => 24,
            'amount' => fake()->numberBetween(300, 3000),
            'status' => OrderStatus::Pending,
            'paid_at' => null,
            'completed_at' => null,
            'access_expires_at' => null,
        ];
    }
}
