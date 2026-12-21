<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\ProveedorController;

Route::redirect('/', '/personas');

Route::resource('empresas', EmpresaController::class);
Route::resource('personas', PersonaController::class);
Route::resource('proveedores', ProveedorController::class)->parameters([
    'proveedores' => 'proveedor'
]);