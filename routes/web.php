<?php

use Illuminate\Support\Facades\Route,
    App\Http\Controllers\MainController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/teste', function () {
    echo 'Hello World Teste';
});

Route::get('/main/{paramUrl}', [MainController::class, 'index']);