<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BahanBakuRequest;
use App\Models\BahanBaku;
use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class BahanBakuController extends Controller
{
    public function index(Request $request)
    {
        $bahan = BahanBaku::with('supplier')->when($request->q, function ($query, $q) {
            $query->whereRaw('LOWER(nama) LIKE ?', ['%' . mb_strtolower($q) . '%']);
        })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.bahan_baku.index', compact('bahan'));
    }

    public function create()
    {
        $supplier = Supplier::orderBy('nama')->get();

        return view('admin.bahan_baku.create', compact('supplier'));
    }

    public function store(BahanBakuRequest $request)
    {
        BahanBaku::create($request->validated());

        return redirect()->route('admin.bahan-baku.index')
            ->with('status', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(BahanBaku $bahanBaku)
    {
        $supplier = Supplier::orderBy('nama')->get();

        return view('admin.bahan_baku.edit', ['bahan' => $bahanBaku, 'supplier' => $supplier]);
    }

    public function update(BahanBakuRequest $request, BahanBaku $bahanBaku)
    {
        $bahanBaku->update($request->validated());

        return redirect()->route('admin.bahan-baku.index')
            ->with('status', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(BahanBaku $bahanBaku)
    {
        if ($bahanBaku->sudahDipakai()) {
            return back()->with('error', "Bahan \"{$bahanBaku->nama}\" tidak bisa dihapus karena sudah dipakai pada transaksi pembelian atau produksi.");
        }

        try {
            $bahanBaku->delete();
        } catch (QueryException $e) {
            return back()->with('error', "Bahan \"{$bahanBaku->nama}\" tidak bisa dihapus karena sudah dipakai transaksi.");
        }

        return redirect()->route('admin.bahan-baku.index')
            ->with('status', 'Bahan baku berhasil dihapus.');
    }
}
