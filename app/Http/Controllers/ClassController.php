<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassModel;

class ClassController extends Controller
{
    public function create() {
        return view('classes.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string',
            'fee' => 'required|numeric',
            
        ]);
        ClassModel::create($request->all());
        return redirect()->route('classes.index');
    }

    public function index() {
        $classes = ClassModel::all();
        return view('classes.index', compact('classes'));
    }
}





