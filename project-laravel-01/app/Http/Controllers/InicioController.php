<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function index(){
        return "Hola desde el index Controller";
    }

    public function saludo($nombre = "invitado"){
        return "¡Hola, " . $nombre . "!";
    }

    public function mensaje(){
        return "¡Bienvenido a mi aplicación!";
    }

    public function mostrar(){
        return "Hola los datos son....";
    }
}
 