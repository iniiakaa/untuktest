<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Halaman Peta Priangan.
     */
    public function map()
    {
        return view('pages.map');
    }

    /**
     * Halaman Event & Budaya (placeholder).
     */
    public function event()
    {
        return view('pages.event');
    }

    /**
     * Halaman Kuliner (placeholder).
     */
    public function culinary()
    {
        return view('pages.culinary');
    }
}
