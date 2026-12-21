@extends('layouts.app')

@section('titulo', 'Nueva persona')

@section('contenido')
    <h1>Nueva persona</h1>
    <form action="{{ route('personas.store') }}" method="POST">
        @include('personas._form')
        <button class="btn btn-primary">Guardar</button>
        <a href="{{ route('personas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection