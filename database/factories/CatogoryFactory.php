<?php

namespace Database\Factories;

use App\Models\Catigore;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Catigore>
 */
class CatogoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
             'name' => fake()->word(),
            'description' => fake()->paragraphs(3, true),
        ];
    }
}
