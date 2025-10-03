<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomAuthController extends Controller
{
    public function login()
    {
        return view('auth.login'); // make sure you have resources/views/auth/login.blade.php
    }

    public function register()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // Handle login/register logic here
    }
}
