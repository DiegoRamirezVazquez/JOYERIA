<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function mostrarLogin()
    {
        return view('inicioSesion');
    }

    public function login(Request $request)
    {
         return redirect()->route('landingpage');
    }

    public function mostrarRegistro()
    {
        return view('registro');
    }

    public function registrar(Request $request)
    {
        return redirect()->route('landingpage');
    }
}
