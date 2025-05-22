<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller {
    
    public function index($paramUrl) {
        return view('MainView', ['parametro' => $paramUrl]);
        //SEGUNDA OPÇÃO return view('MainView')->with('parametro', $paramUrl);
    }
}