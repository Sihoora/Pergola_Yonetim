<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_code' => fake()->unique()->numberBetween(1, 99999),
            'order_type' => fake()->randomElement(['Profil', 'Kumaş', 'Motor']),
            'product_name' => fake()->randomElement(['Alüminyum profil', 'Düz krem kumaş', 'Somfy motor']),
            'quantity' => fake()->numberBetween(1, 50),
            'created_by' => User::factory(),
        ];
    }
}
