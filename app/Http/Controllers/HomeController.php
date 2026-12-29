<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class HomeController extends Controller
{
    public function index()
    {
        $produks = Produk::orderBy('id', 'asc')->get();

        return view('home', compact('produks'));
    }
}
