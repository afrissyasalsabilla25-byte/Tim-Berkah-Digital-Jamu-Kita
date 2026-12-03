<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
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
        return [
            'name' => fake()->unique()->words(3, true),
            'category' => fake()->randomElement(Product::CATEGORIES),
            'price' => fake()->numberBetween(15, 60) * 1000,
            'stock' => fake()->numberBetween(12, 50),
            'unit' => 'btl',
            'tags' => ['Herbal Alami'],
            'image' => null,
            'is_available' => true,
            'description' => fake()->sentence(),
        ];
    }
}
