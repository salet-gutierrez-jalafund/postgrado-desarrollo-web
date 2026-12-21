<?php

namespace Database\Factories;

use App\Models\Empresa;
use Illuminate\Database\Eloquent\Factories\Factory;

class PersonaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'ci'               => $this->faker->unique()->numerify('#######'),
            'nombres'          => $this->faker->firstName(),
            'apellidos'        => $this->faker->lastName(),
            'fecha_nacimiento' => $this->faker->date('Y-m-d', '-18 years'),
            'email'            => $this->faker->unique()->safeEmail(),
            'telefono'         => $this->faker->numerify('7#######'),
            'direccion'        => $this->faker->address(),
            'empresa_id'       => Empresa::inRandomOrder()->first()?->id,
        ];
    }
}