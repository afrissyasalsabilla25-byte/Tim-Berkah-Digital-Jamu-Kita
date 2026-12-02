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
            'category_filter' => fake()->randomElement(['pencernaan', 'stamina', 'imunitas']),
            'category_label' => 'HERBAL TRADISIONAL',
            'top_badge' => 'Segar Alami',
            'rating' => '4.9 (100+)',
            'price' => fake()->numberBetween(15, 60) * 1000,
            'image' => null,
            'is_available' => true,
            'description' => fake()->sentence(),
            'attributes' => ['Netto 350ml', 'Alami'],
        ];
    }
}
