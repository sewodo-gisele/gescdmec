<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RecuController extends Controller
{
    public function index()
    {
        return view('components.recu');
    }
}
