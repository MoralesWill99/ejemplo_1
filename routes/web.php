<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SitioController;

Route::get('/',             [SitioController::class, 'home'])->name('home');
Route::get('/servicios',    [SitioController::class, 'servicios'])->name('servicios');
Route::get('/contacto',     [SitioController::class, 'contacto'])->name('contacto');
Route::post('/contacto',    [SitioController::class, 'enviarContacto'])->name('contacto.enviar');