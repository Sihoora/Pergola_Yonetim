<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Urun;
use Illuminate\Database\Eloquent\Factories\Factory;

class UrunFactory extends Factory
{
    public function definition(): array
    {
        return [
            ...array_map(fn (array $secenekler) => fake()->randomElement($secenekler), Urun::SECENEKLER),
            'proje_id' => Project::factory(),
            'urun_name' => fake()->randomElement(Urun::GRUPLAR),
            'en' => (string) fake()->numberBetween(300, 1300),
            'boy' => (string) fake()->numberBetween(300, 1000),
        ];
    }
}
