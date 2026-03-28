<?php

use App\Http\Controllers\MainController;
use App\Http\Middleware\CheckIsLogged;
use App\Http\Middleware\CheckIsNotLogged;
use Illuminate\Support\Facades\Route,
    App\Http\Controllers\ControllerLogin;

// Rotas com usuário não logado
Route::middleware([CheckIsNotLogged::class])->group(function() {
    Route::get('/login', [ControllerLogin::class, 'login']);
    Route::post('/loginSubmit', [ControllerLogin::class, 'loginSubmit']);
});

// Rotas com usuário logado
Route::middleware([CheckIsLogged::class])->group(function(){
    Route::get('/', [MainController::class, 'index'])->name('Menu');
    Route::get('/newNote', [MainController::class, 'newNote'])->name('Nova Nota');
    Route::get('/logout', [ControllerLogin::class, 'logout'])->name('Logout');
});
