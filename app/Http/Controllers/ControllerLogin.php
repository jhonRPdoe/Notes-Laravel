<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControllerLogin extends Controller {
    
    public function login() {
        return view('ViewLogin');
    }

    public function loginSubmit(Request $request) {
        $request->validate(['text_username' => 'required', 'text_password' => 'required']);

        $username = $request->input('text_username');
        $password = $request->input('text_password');

        echo 'OK!';
    }

    public function logout() {
        echo 'logout';
    }
}