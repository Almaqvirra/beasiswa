<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\beasiswa;

class HomeController extends Controller
{
    public function index()
    {
        $beasiswa = beasiswa::all();
        return view('dashboard', compact('beasiswa'));
    }
}
