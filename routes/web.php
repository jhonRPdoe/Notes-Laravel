<?php

use Illuminate\Support\Facades\Route,
    App\Http\Controllers\loginController;

Route::get('/login', [loginController::class, 'login']);
Route::post('/loginSubmit', [loginController::class, 'loginSubmit']);
Route::get('/logout', [loginController::class, 'logout']);