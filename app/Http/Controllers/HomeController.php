<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda dengan carousel dan kartu regional Priangan.
     */
    public function index()
    {
        return view('home');
    }
}
