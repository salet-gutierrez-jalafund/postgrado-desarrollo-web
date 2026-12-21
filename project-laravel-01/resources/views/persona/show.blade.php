@extends('layouts.master')

@section('contenido')
    <h1>Persona Show</h1>
    <p>Nombre: {{ $nombre }}</p>
    <p>Apellido: {{ $apellido }}</p>
    <p>Edad: {{ $edad }}</p>
    <p>Email: {{ $email }}</p>
    <p>Nombre: {!!$nombre!!}</p>
    <p>Apellido: <?php echo $apellido; ?></p>
@endsection