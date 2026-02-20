<?php

namespace App\Http\Controllers\Frontend; // Pastikan namespace-nya menunjuk ke folder frontend

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $nama = "Izhaa";
        $pelajaran = ["Web Framework", "Perawatan Perangkat Lunak", "Mobile Framework"];
        
        // Mengarahkan ke file resources/views/frontend/home.blade.php
        return view('frontend.home', compact('nama', 'pelajaran'));
    }
}