@extends('layouts.app')

@section('titulo', 'Acerca de')

@section('contenido')
    <h1>Acerca de la práctica</h1>
    <p>
        La Práctica Nro. 1 abarca tres bloques: herencia y clases abstractas,
        interfaces y traits, y un primer proyecto en Laravel con controladores,
        rutas y vistas Blade.
    </p>
    <p>
        En esta sección se muestran los controladores <code>InicioController</code> y
        <code>VehiculoController</code>, declarados en <code>routes/web.php</code> y
        renderizados con Blade.
    </p>
@endsection