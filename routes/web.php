<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PrestamoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Ruta principal que muestra la vista de bienvenida de Laravel
Route::get('/', function () {
    return view('welcome');
});

// Rutas de la API para cumplir con la Guía 01 (CRUD Completo)
// Estas líneas habilitan index, store, show, update y destroy automáticamente
Route::resource('autores', AutorController::class);
Route::resource('libros', LibroController::class);
Route::resource('categorias', CategoriaController::class);
Route::resource('prestamos', PrestamoController::class);