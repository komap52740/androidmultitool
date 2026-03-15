<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\ProductPeriod;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $period = fake()->randomElement(ProductPeriod::cases());

        return [
            'product_id' => Product::factory(),
            'public_id' => (string) Str::ulid(),
            'order_number' => 'UR-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'period' => $period,
            'period_label' => $period->label(),
            'period_duration_hours' => $period->durationInHours(),
            'amount' => fake()->numberBetween(300, 3000),
            'status' => OrderStatus::Pending,
            'paid_at' => null,
            'completed_at' => null,
            'access_expires_at' => null,
        ];
    }
}
