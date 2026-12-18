<?php

namespace App\Http\Controllers;

class HomeController extends Controller {

    public function index(){
        return view('prayer.index');
    }

    // TAMBAHKAN INI
    public function calendar(){
        return view('calendar.index');
    }
}
