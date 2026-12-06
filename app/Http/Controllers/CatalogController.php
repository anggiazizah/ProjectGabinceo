<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class CatalogController extends Controller
{
    /** Halaman Guest: katalog baca saja. */
    public function index()
    {
        $produk = Produk::orderBy('nama')->get();

        return view('katalog', compact('produk'));
    }
}
