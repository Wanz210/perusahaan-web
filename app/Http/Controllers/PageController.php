<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Fungsi untuk menampilkan halaman Home
    public function home()
    {
        return view('pages.home'); // Mengarahkan ke file views/pages/home.blade.php
    }

    // Fungsi untuk menampilkan halaman Tentang Kami
    public function tentang()
    {
        return view('pages.tentang'); // Mengarahkan ke file views/pages/tentang.blade.php
    }
}
