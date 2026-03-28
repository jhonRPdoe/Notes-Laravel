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

        // check if user exists
        $oUser = User::where('username', $username)->where('deleted_at', NULL)->first();

        if (!$oUser) {
            return redirect()->back()->withInput()->with('loginError', 'Nome ou senha incorretos.');
        }

        // check if password is correct
        if (!password_verify($password, $oUser->password)) {
            return redirect()->back()->withInput()->with('loginError', 'Senha incorreta.');
        }

        // update last login column
        $oUser->last_login = date('Y-m-d H:i:s');
        $oUser->save();

        // login user
        session([
            'user' => [
                'id' => $oUser->id,
                'username' => $oUser->username
            ]
        ]);

        // Redireciona para a página principal da aplicação
        return redirect()->to('/');
    }

    public function logout() {
        session()->forget('user');
        return redirect()->to('/login');
    }
}