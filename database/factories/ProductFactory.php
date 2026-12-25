<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'sku' => strtoupper(fake()->unique()->bothify('??-####')),
            'name' => ucfirst(fake()->words(2, true)),
            'unit' => 'pcs',
            'reorder_level' => 5,
            'unit_cost' => fake()->randomFloat(2, 1, 200),
        ];
    }

    /** Sets the starting quantity directly (it isn't mass assignable). */
    public function withQuantity(int $quantity): static
    {
        return $this->afterMaking(fn (Product $p) => $p->quantity = $quantity);
    }
}
