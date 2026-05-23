<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Curso>
 */
class CursoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'catedratico_id' => \App\Models\Catedratico::inRandomOrder()->first()->id,
            'nombre'         => fake()->words(2, true),
            'codigo'         => fake()->unique()->bothify('CUR-####'),
            'creditos'       => fake()->numberBetween(1, 5),
        ];
    }
}
