<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request,
    PDOException;

class ControllerLogin extends Controller {
    
    public function login() {
        return view('ViewLogin');
    }

    public function loginSubmit(Request $request) {
        $request->validate([
                            'text_username' => ['required', 'email'], 
                            'text_password' => ['required', 'min:6', 'max:16']
                        ],
                        // errors messages
                        [
                            'text_username.required' => 'O campo Username é obrigatório',
                            'text_username.email' => 'O campo Username deve ser preenchido com um email válido',
                            'text_password.required' => 'O campo Password é obrigatório',
                            'text_password.min' => 'O campo Password deve ter pelo menos :min caracteres',
                            'text_password.max' => 'O campo Password deve ter no máximo :max caracteres'
                        ]);

        $username = $request->input('text_username');
        $password = $request->input('text_password');

        // get all users
        // $users = User::all()->toArray();

        // get all users User instanciado
        $oModelUser = new User();
        $users = $oModelUser->all()->toArray();

        echo '<pre>';
        print_r($users);
    }

    public function logout() {
        echo 'logout';
    }
}