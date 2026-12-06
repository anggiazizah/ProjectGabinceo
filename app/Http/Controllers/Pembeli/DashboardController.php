<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Preorder;

class DashboardController extends Controller
{
    public function index()
    {
        $milik = Preorder::where('user_id', auth()->id());

        $hitung = (clone $milik)
            ->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $terakhir = (clone $milik)->latest()->take(5)->get();

        return view('pembeli.dashboard', compact('hitung', 'terakhir'));
    }
}
