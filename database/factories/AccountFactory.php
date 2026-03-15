<?php

namespace Database\Factories;

use App\Enums\AccountStatus;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Account>
 */
class AccountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'username' => fake()->unique()->userName(),
            'password' => 'DemoPass123',
            'status' => AccountStatus::Available,
            'assigned_to_order_id' => null,
            'expires_at' => null,
        ];
    }
}
