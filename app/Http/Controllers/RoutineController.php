<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoutineController extends Controller
{
    public function index() {
        $routines = Routine::with('teacher')->get();
        return view('routines', compact('routines'));
    }
}
