<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Web route
    public function index()
    {
        $data = [
            'title' => 'Welcome to My App',
            'message' => 'This is the homepage loaded using Blade view.'
        ];

        return view('home', $data);
    }

    // API route
    public function api()
    {
        return response()->json([
            'title' => 'Welcome to My App',
            'message' => 'This is the homepage loaded using API.'
        ]);
    }
}
