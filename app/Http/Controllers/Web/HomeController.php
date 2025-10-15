<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // TODO: Return marketing homepage view
        return view('home');
    }
}
