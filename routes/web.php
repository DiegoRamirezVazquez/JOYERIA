<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;

// Página principal
Route::get('/', function () {
    return view('index');
})->name('index');

// Páginas del sitio
Route::get('/landingpage', [PageController::class, 'landingpage'])->name('landingpage');
Route::get('/nosotros', [PageController::class, 'nosotros'])->name('nosotros');
Route::get('/referencias', [PageController::class, 'referencias'])->name('referencias');
Route::get('/catalogo', [PageController::class, 'catalogo'])->name('catalogo');
Route::get('/carrito', [PageController::class, 'carrito'])->name('carrito');
Route::get('/wishlist', [PageController::class, 'wishlist'])->name('wishlist');
Route::get('/usuario', [PageController::class, 'usuario'])->name('usuario');
Route::get('/preguntas', [PageController::class, 'preguntas'])->name('preguntas');
Route::get('/metodos', [PageController::class, 'metodos'])->name('metodos');

// Autenticación
Route::get('/inicio-sesion', [AuthController::class, 'mostrarLogin'])->name('login.mostrar');
Route::post('/inicio-sesion', [AuthController::class, 'login'])->name('login.enviar');

Route::get('/registro', [AuthController::class, 'mostrarRegistro'])->name('registro.mostrar');
Route::post('/registro', [AuthController::class, 'registrar'])->name('registro.enviar');
