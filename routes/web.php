<?php

use Illuminate\Support\Facades\Route,
    App\Http\Controllers\ControllerLogin;

Route::get('/login', [ControllerLogin::class, 'login']);
Route::post('/loginSubmit', [ControllerLogin::class, 'loginSubmit']);
Route::get('/logout', [ControllerLogin::class, 'logout']);