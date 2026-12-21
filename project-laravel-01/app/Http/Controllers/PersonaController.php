<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PersonaController extends Controller
{
    public function index(){
        //return "Persona Controller index";
        return view('persona.index');
    }

    public function create(){
        //return "Persona Controller create";
        return view('persona.create');
    }

    public function show(){
        //return "Persona Controller show";
        $datos = [
            'nombre' => 'Salet',
            'apellido' => 'Gutierrez',
            'edad' => 30,
            'email' => 'salet.gutierrez@example.com'
            ];
        return view('persona.show', $datos);
    }
}
 