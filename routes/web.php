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

    // Inclusão da nota
    Route::get('/newNote', [MainController::class, 'newNote'])->name('Adicionar Nota');
    Route::post('/submitNewNote', [MainController::class, 'submitNewNote'])->name('submitNewNote');
    // Edição da nota
    Route::get('/editNote/{id}', [MainController::class, 'editNote'])->name('Editar Nota');
    Route::post('/submitEditNote', [MainController::class, 'submitEditNote'])->name('submitEditNote');
    // Excluir da nota
    Route::get('/deleteNote/{id}', [MainController::class, 'deleteNote'])->name('Excluir Nota');
    Route::get('/submitDeleteNote/{id}', [MainController::class, 'submitDeleteNote'])->name('submitDeleteNote');

    Route::get('/logout', [ControllerLogin::class, 'logout'])->name('Logout');
});
