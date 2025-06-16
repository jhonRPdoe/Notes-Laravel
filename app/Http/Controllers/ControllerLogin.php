<?php

namespace App\Http\Controllers;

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

        // teste database
        try {
            DB::connection()->getPdo();
            echo 'Conexão Estabelecida';
        } catch (PDOException $erro) {
            echo 'Erro de Conexão: ' . $erro->getMessage();
        }
        echo 'Fim';
    }

    public function logout() {
        echo 'logout';
    }
}