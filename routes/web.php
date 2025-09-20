<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuariosController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/registro',[UsuariosController::class,'Registrar'])->name('reg');
Route::post('/registro',[UsuariosController::class,'HacerRegistrar'])->name('hacer-registro');
