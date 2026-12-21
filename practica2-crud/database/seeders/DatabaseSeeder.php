<?php

namespace Database\Seeders;

use App\Models\Empresa;
use App\Models\Persona;
use App\Models\Proveedor;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Empresa::factory(5)->create()->each(function ($empresa) {
            Persona::factory(3)->create(['empresa_id' => $empresa->id]);
            Proveedor::factory(2)->create(['empresa_id' => $empresa->id]);
        });

        // Algunas personas sin empresa
        Persona::factory(2)->create(['empresa_id' => null]);
    }
}