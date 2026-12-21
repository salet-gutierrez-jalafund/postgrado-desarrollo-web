@extends('layouts.app')

@section('titulo', 'Nueva empresa')

@section('contenido')
    <h1>Nueva empresa</h1>
    <form action="{{ route('empresas.store') }}" method="POST">
        @include('empresas._form')
        <button class="btn btn-primary">Guardar</button>
        <a href="{{ route('empresas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection