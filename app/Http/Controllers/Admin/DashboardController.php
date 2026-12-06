<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\Preorder;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $stat = [
            'produk'         => Produk::count(),
            'bahan'          => BahanBaku::count(),
            'po_diajukan'    => Preorder::where('status', 'diajukan')->count(),
            'bayar_menunggu' => Preorder::where('status_bayar', 'menunggu_verifikasi')->count(),
            'siap_antar'     => Preorder::where('status', 'disetujui')->count(),
        ];

        $produkMenipis = Produk::where('stok', '<=', 5)->orderBy('stok')->take(5)->get();
        $bahanMenipis  = BahanBaku::whereColumn('stok', '<=', 'stok_minimum')->orderBy('nama')->take(5)->get();
        $preorderBaru  = Preorder::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stat', 'produkMenipis', 'bahanMenipis', 'preorderBaru'));
    }
}
