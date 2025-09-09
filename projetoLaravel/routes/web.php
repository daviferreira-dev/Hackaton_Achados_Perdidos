<?php

use App\Http\Controllers\cadastroController;
use App\Http\Controllers\loginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [loginController::class, 'index']);
Route::get('/cadastro', [cadastroController::class, 'index']);
Route::post('/cadastro', [cadastroController::class, 'store']);

Route::get('/teste', function () {
    return view('testes');
});