<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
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
            'price_6_hours' => fake()->numberBetween(250, 500),
            'duration_24_hours' => 24,
            'price_24_hours' => fake()->numberBetween(500, 900),
            'duration_7_days' => 24 * 7,
            'price_7_days' => fake()->numberBetween(1800, 3500),
            'duration_30_days' => 24 * 30,
            'price_30_days' => fake()->numberBetween(4500, 9900),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }
}
