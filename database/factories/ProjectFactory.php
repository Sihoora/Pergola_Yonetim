<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'proje_kodu' => fake()->unique()->numberBetween(1, 99999).'-'.now()->year.'-00',
            'created_by' => User::factory(),
            'proje_adi' => fake()->city().' Pergola',
            'musteri' => fake()->name(),
            'teslim_tarihi' => fake()->dateTimeBetween('+1 week', '+3 months')->format('Y-m-d'),
        ];
    }
}
