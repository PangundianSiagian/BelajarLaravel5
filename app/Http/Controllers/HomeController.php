<?php

namespace App\Http\Controllers;

use App\Models\Motor; 
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        $motors = Motor::all();
        $data =  Motor::with('katagorimotor')->get();
        return view('home', [
            'motors' => $data
        ]);
    }
}