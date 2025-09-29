<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UtilController extends Controller
{
    public function index() {

        $myName = 'Simao Cardoso';
        $loginUser = [
            'name' => 'Simao Cardoso',
            'email' => 'simao@gmail.com',
            'phone' => '961233333'
        ];

        return view('utils.homepage', compact('myName', 'loginUser',));
    }

}


