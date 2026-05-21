<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        if (!session()->has('admin')) {
            return redirect()->route('login');
        }
        return view('home');
    }
}
