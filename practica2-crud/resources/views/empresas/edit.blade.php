@extends('layouts.app')

@section('titulo', 'Editar empresa')

@section('contenido')
    <h1>Editar empresa</h1>
    <form action="{{ route('empresas.update', $empresa) }}" method="POST">
        @method('PUT')
        @include('empresas._form')
        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('empresas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection