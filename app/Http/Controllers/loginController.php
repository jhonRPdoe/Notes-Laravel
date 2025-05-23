<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class loginController extends Controller {
    
    public function login() {
        return view('loginView');
    }

    public function loginSubmit(Request $request) {
        echo 'Login Efetuado';
    }

    public function logout() {
        echo 'logout';
    }
}