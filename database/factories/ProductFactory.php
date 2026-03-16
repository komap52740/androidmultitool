<?php

namespace Database\Factories;

use App\Enums\DurationUnit;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'UnlockTool Xiaomi',
            'FRP Samsung',
            'DFT Pro Huawei',
            'MTK Auth Universal',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'short_description' => fake()->sentence(10),
            'description' => '<p>' . fake()->paragraph(3) . '</p><p>' . fake()->paragraph(3) . '</p>',
            'screenshots' => [],
            'duration_6_hours' => 6,
            'price_6_hours' => 0,
            'duration_24_hours' => 24,
            'price_24_hours' => 0,
            'duration_7_days' => 24 * 7,
            'price_7_days' => 0,
            'duration_30_days' => 24 * 30,
            'price_30_days' => 0,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Product $product): void {
            if ($product->slots()->exists()) {
                return;
            }

            $product->slots()->createMany([
                [
                    'duration_value' => 6,
                    'duration_unit' => DurationUnit::Hours,
                    'price' => fake()->numberBetween(250, 500),
                    'sort_order' => 1,
                ],
                [
                    'duration_value' => 24,
                    'duration_unit' => DurationUnit::Hours,
                    'price' => fake()->numberBetween(500, 900),
                    'sort_order' => 2,
                ],
                [
                    'duration_value' => 7,
                    'duration_unit' => DurationUnit::Days,
                    'price' => fake()->numberBetween(1800, 3500),
                    'sort_order' => 3,
                ],
                [
                    'duration_value' => 1,
                    'duration_unit' => DurationUnit::Months,
                    'price' => fake()->numberBetween(4500, 9900),
                    'sort_order' => 4,
                ],
            ]);
        });
    }
}
