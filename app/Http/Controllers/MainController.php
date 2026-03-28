<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller {

    public function index() {
        echo 'Aplicação iniciada.';
    }

    public function newNote() {
        echo 'Nova nota.';
    }
}