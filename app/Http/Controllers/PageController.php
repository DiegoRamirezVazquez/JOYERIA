<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function index() { return view('index'); }
    public function landingpage() { return view('landingpage'); }
    public function nosotros() { return view('nosotros'); }
    public function referencias() { return view('referencias'); }
    public function catalogo() { return view('catalogo'); }
    public function carrito() { return view('carrito'); }
    public function wishlist() { return view('wishlist'); }
    public function usuario() { return view('usuario'); }
    public function preguntas(){return view('preguntas');}
    public function metodos(){return view('metodos');
    }
}
