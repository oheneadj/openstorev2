<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StockMovement>
 */
class StockMovementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(['purchase', 'sale', 'adjustment', 'return']),
            'quantity' => $this->faker->numberBetween(1, 100),
            'reference' => 'REF-' . strtoupper($this->faker->bothify('???-#####')),
            'product_id' => \App\Models\Product::factory(),
        ];
    }
}
