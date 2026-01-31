<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use Illuminate\Support\Str;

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
        $name = fake()->unique()->name();
        $slug = Str::slug($name);
        return [
            'name' => $name,
            'slug' => $slug,
            'description' => fake()->text(),
            'price' => fake()->randomFloat(2, 0, 1000),
            'quantity' => fake()->numberBetween(0, 100),
            'image' => fake()->imageUrl(),
            'category' => fake()->word(),
            'parent_id' => Product::inRandomOrder()->first()->id ?? null,
            'status' => fake()->randomElement(['active', 'inactive', 'draft']),
        ];
    }
}
