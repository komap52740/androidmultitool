<?php

namespace Database\Factories;

use App\Enums\DurationUnit;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductSlot>
 */
class ProductSlotFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'duration_value' => fake()->randomElement([6, 12, 24, 7, 14, 30]),
            'duration_unit' => fake()->randomElement(DurationUnit::cases()),
            'price' => fake()->numberBetween(300, 5000),
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
