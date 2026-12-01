<?php

namespace App\Http\Controllers;

abstract class Controller
{
    // Display the reg page

    public function create(): View
    {
        return view('auth.register');
    }

    // Handle a registration request
    public function store(Request $request)
}
