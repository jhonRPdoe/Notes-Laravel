<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller {
    
    public function index($paramUrl) {
        return view('MainView', ['parametro' => $paramUrl]);
        //SEGUNDA OPÇÃO return view('MainView')->with('parametro', $paramUrl);
    }

    public function page2($paramUrl) {
        return view('page2View', ['parametro' => $paramUrl]);
    }

    public function page3($paramUrl) {
        return view('page3View', ['parametro' => $paramUrl]);
    }
}