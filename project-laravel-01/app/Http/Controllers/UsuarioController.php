<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;
use App\Models\Usuario;

class UsuarioController extends Controller
{
    public function login(){
        //echo sha1('osito666');
        return view('login');
    }

    public function menu(){
        echo "Bienvenido al menú de usuario";
    }

    public function processLogin(Request $request): RedirectResponse{
        $request->validate([
            'nombre' => 'required',
            'clave' => 'required',
        ]);

        //$nombre = $request->input('nombre');
        $nombre = $request->nombre;
        $clave = sha1($request->clave);
        $data = Usuario::where(['nombre' => $nombre, 'clave' => $clave])->first();
        //dd($data);
        //exit;
        if($data != null){
            $data_session = [
                'status' => true,
                'nombre' => $data->nombre,
                'mensaje' => 'Logueado correctamente',
            ];
            Session::put('data_session', $data_session);

            return redirect('/usuario/menu');
        }

        return redirect('/usuario/login');
    }

    public function logout(): RedirectResponse{
        Session::flush();
        return redirect('/usuario/login');
    }
}
 