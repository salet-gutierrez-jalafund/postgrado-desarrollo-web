<?php

namespace Database\Factories;

use App\Models\Empresa;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProveedorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'codigo'     => 'PRV-' . $this->faker->unique()->numerify('###'),
            'nombre'     => $this->faker->company(),
            'tipo'       => $this->faker->randomElement(['bienes', 'servicios']),
            'contacto'   => $this->faker->name(),
            'email'      => $this->faker->unique()->companyEmail(),
            'telefono'   => $this->faker->numerify('7#######'),
            'activo'     => $this->faker->boolean(80),
            'empresa_id' => Empresa::inRandomOrder()->first()?->id ?? Empresa::factory(),
        ];
    }
}