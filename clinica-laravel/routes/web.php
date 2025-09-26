<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ClienteController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/registro', [ClienteController::class, 'mostrarFormulario'])->name('registro.form');
Route::post('/guardar-cliente', [ClienteController::class, 'guardarCliente'])->name('guardar.cliente');
Route::get('/resultados', [ClienteController::class, 'mostrarResultados'])->name('resultados');