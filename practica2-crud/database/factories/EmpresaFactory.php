<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EmpresaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nit'          => (string) $this->faker->unique()->numerify('########'),
            'razon_social' => $this->faker->company(),
            'rubro'        => $this->faker->word(),
            'email'        => $this->faker->unique()->companyEmail(),
            'telefono'     => $this->faker->numerify('7#######'),
            'direccion'    => $this->faker->address(),
            'sitio_web'    => $this->faker->optional()->url(),
        ];
    }
}