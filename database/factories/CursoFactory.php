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
            'nombre'         => fake()->randomElement([
                    'Matemáticas', 'Física', 'Química', 'Biología',
                    'Historia', 'Geografía', 'Inglés', 'Español',
                    'Programación', 'Base de Datos', 'Redes',
                    'Estadística', 'Cálculo', 'Álgebra', 'Contabilidad',
                ]) . ' ' . fake()->randomElement(['I', 'II', 'III', 'IV', 'V']),
            'codigo'         => fake()->unique()->bothify('CUR-####'),
            'creditos'       => fake()->numberBetween(1, 5),
        ];
    }
}
