<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
        $name = fake()->unique()->words(3, true);

        return [
            'category_id' => Category::factory(),
            'name' => ucwords($name),
            'slug' => Str::slug($name),
            'sku' => strtoupper(fake()->bothify('FORX-####??')),
            'description' => fake()->paragraph(),
            'price' => fake()->numberBetween(20_000, 2_000_000),
            'stock' => fake()->numberBetween(0, 100),
            'weight_grams' => fake()->numberBetween(50, 5_000),
            'brand' => 'FOR-X',
            'is_featured' => false,
            'is_active' => true,
        ];
    }
}
