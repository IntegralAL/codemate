<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ViewController extends Controller
{
    //
    public function balance(Request $request) {
        $balance = 'Не указан';
        return view('balance', $balance);
    }

}
