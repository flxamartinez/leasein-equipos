<?php

namespace Database\Factories;

use App\Models\Equipo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipo>
 */
class EquipoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    public function definition(): array
    {
        return [
            'codigo' => fake()->unique()->bothify('EQ-####'),
            'tipo' => fake()->randomElement(['Laptop', 'PC', 'Monitor', 'Tablet', 'Impresora']),
            'cliente' => fake()->company(),
            'estado' => 'Alquilado',
            'fecha_entrega' => fake()->date(),
        ];
    }
}
