<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaraT;

class FeaturesController extends Controller
{
    public function index()
    {
        $laraT = LaraT::all();

        return view('features', compact('laraT'));
    }
}
