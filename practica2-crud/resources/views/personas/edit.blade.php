@extends('layouts.app')

@section('titulo', 'Editar persona')

@section('contenido')
    <h1>Editar persona</h1>
    <form action="{{ route('personas.update', $persona) }}" method="POST">
        @method('PUT')
        @include('personas._form')
        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('personas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection