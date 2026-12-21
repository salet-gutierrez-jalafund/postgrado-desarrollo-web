<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\VehiculoController;

Route::get('/', [InicioController::class, 'index'])->name('inicio');
Route::get('/acerca-de', [InicioController::class, 'acercaDe'])->name('acerca');
Route::get('/vehiculos', [VehiculoController::class, 'index'])->name('vehiculos.index');
Route::get('/vehiculos/{placa}', [VehiculoController::class, 'show'])->name('vehiculos.show');