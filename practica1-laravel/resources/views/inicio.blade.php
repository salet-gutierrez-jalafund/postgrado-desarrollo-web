@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <h1>Bienvenida {{ $nombre }}</h1>
    <p>Fecha actual: <strong>{{ $fecha }}</strong></p>
    <p>Esta es la página principal de la Práctica Nro. 1 de Programación Orientada a Objetos en PHP.</p>
@endsection