<?php

namespace Database\Factories;

use App\Models\Category;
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
        $threshold = fake()->numberBetween(3, 10);

        return [
            'category_id' => Category::factory(),
            'name' => ucfirst(fake()->words(3, true)),
            'sku' => strtoupper(fake()->unique()->bothify('???-#####')),
            'description' => fake()->optional()->paragraph(),
            'price' => fake()->randomFloat(2, 2, 500),
            'stock' => fake()->numberBetween(0, 60),
            'low_stock_threshold' => $threshold,
            'is_active' => fake()->boolean(90),
        ];
    }

    /**
     * Produit dont le stock est sous le seuil d'alerte.
     */
    public function lowStock(): static
    {
        return $this->state(fn () => [
            'stock' => fake()->numberBetween(0, 3),
            'low_stock_threshold' => 5,
        ]);
    }
}
