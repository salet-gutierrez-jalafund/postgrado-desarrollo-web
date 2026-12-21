<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class InicioController extends Controller
{
    public function index(): View
    {
        return view('inicio', [
            'nombre' => 'Salet Yasmin Gutierrez Nava',
            'fecha'  => now()->format('d/m/Y H:i'),
        ]);
    }

    public function acercaDe(): View
    {
        return view('acerca');
    }
}