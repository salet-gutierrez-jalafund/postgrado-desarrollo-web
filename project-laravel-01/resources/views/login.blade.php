@extends('layouts.master')

@section('contenido')
    <h1>Login</h1>
    <form method="POST" action="{{ route('login.verificar') }}">
        @csrf
        <div>
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre" required>
        </div>
        <div>
            <label for="clave">Clave:</label>
            <input type="password" name="clave" id="clave" required>
        </div>
        <button type="submit">Iniciar sesión</button>
    </form>
@endsection
 