<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Catedratico>
 */
class CatedraticoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre'       => fake()->firstName(),
            'apellido'     => fake()->lastName(),
            'telefono'     => fake()->phoneNumber(),
            'correo'       => fake()->unique()->safeEmail(),
            'especialidad' => fake()->randomElement([
                'Matemáticas', 'Programación', 'Física',
                'Química', 'Historia', 'Inglés', 'Biología'
            ]),
        ];
    }
}
