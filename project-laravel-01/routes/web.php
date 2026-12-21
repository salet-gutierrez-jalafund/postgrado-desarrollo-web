<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UsuarioController;

Route::get('/', function () {
    //return view('welcome');
    echo "Hello World";
});

//Route::get('/saludo', function () {
//    echo "¡Hola, mundo!";
//});

Route::get('/saludo/{nombre}', function ($nombre) {
    echo "¡Hola, " . $nombre . "!";
});

//Route::get('/saludo/{nombre?}', function ($nombre="invitado") {
//    echo "¡Hola, " . $nombre . "!";
//});

Route::get('/operaciones/{num1}/{num2}', function ($num1, $num2) {
    $suma = $num1 + $num2;
    $resta = $num1 - $num2;
    $multiplicacion = $num1 * $num2;
    $division = ($num2 != 0) ? ($num1 / $num2) : "No se puede dividir por cero";

    echo "Suma: " . $suma . "<br>";
    echo "Resta: " . $resta . "<br>";
    echo "Multiplicación: " . $multiplicacion . "<br>";
    echo "División: " . $division . "<br>";
});

Route::get('/inicio', [InicioController::class, 'index']);
Route::get('/saludo/{nombre?}', [InicioController::class, 'saludo']);
Route::get('/mensaje', [InicioController::class, 'mensaje']);
Route::get('/mostrar', [InicioController::class, 'mostrar']);

//Route::get('/persona', [PersonaController::class, 'index']);
//Route::get('/persona/create', [PersonaController::class, 'create']);
//Route::get('/persona/show', [PersonaController::class, 'show']);

Route::controller(PersonaController::class)->group(function () {
    Route::get('/persona', 'index');
    Route::get('/persona/create', 'create');
    Route::get('/persona/show', 'show');
});

Route::controller(ProductoController::class)->group(function () {
    Route::get('/producto', 'index')->name('productos.index')->middleware('verify');
    Route::get('/producto/create', 'create')->name('productos.create');;
    Route::post('/producto/store', 'store')->name('productos.store');
    Route::get('/producto/{id}/edit', 'edit')->name('productos.edit');
    Route::put('/producto/{id}/update', 'update')->name('productos.update');
    Route::get('/producto/{id}/destroy', 'destroy')->name('productos.destroy');
    Route::delete('/producto/{id}/delete', 'delete')->name('productos.delete');
});

Route::controller(UsuarioController::class)->group(function () {
    Route::get('/usuario/login', 'login')->name('usuario.login');
    Route::post('/usuario/processLogin', 'processLogin')->name('login.verificar');
    Route::get('/usuario/menu', 'menu')->name('usuario.menu')->middleware('verify');
    Route::get('/usuario/logout', 'logout')->name('usuario.logout');
});
 