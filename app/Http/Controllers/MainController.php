<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller {

    public function index() {
        // Carregar as notas

        // Exibe a tela principal
        return view('ViewIndex');
    }

    public function newNote() {
        echo 'Nova nota.';
    }
}