<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class MainController extends Controller {

    public function index() {
        // Carregar as notas
        $userId = session('user.id');
        $notes = User::find($userId)->notes()->get()->toArray();

        // Exibe a tela principal
        return view('ViewIndex', ['notes' => $notes]);
    }

    public function newNote() {
        echo 'Nova nota.';
    }
}