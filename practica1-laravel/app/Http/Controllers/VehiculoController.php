<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class VehiculoController extends Controller
{
    private array $vehiculos = [
        ['placa' => '1234-ABC', 'tipo' => 'Moto',      'capacidadKg' => 25,   'tarifaPorKm' => 2.50],
        ['placa' => '5678-DEF', 'tipo' => 'Camión',    'capacidadKg' => 2000, 'tarifaPorKm' => 6.00],
        ['placa' => 'BICI-01',  'tipo' => 'Bicicleta', 'capacidadKg' => 15,   'tarifaPorKm' => 1.50],
        ['placa' => 'BICI-02',  'tipo' => 'Bicicleta', 'capacidadKg' => 20,   'tarifaPorKm' => 2.00],
        ['placa' => '9012-GHI', 'tipo' => 'Moto',      'capacidadKg' => 30,   'tarifaPorKm' => 2.50],
    ];

    public function index(): View
    {
        return view('vehiculos.index', [
            'vehiculos' => $this->vehiculos,
        ]);
    }

    public function show(string $placa): View
    {
        $vehiculo = collect($this->vehiculos)->firstWhere('placa', $placa);

        if (!$vehiculo) {
            abort(404);
        }

        return view('vehiculos.show', compact('vehiculo'));
    }
}