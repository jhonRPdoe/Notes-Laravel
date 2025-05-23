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
Route::get('/page2/{paramUrl}', [MainController::class, 'page2']);
Route::get('/page3/{paramUrl}', [MainController::class, 'page3']);