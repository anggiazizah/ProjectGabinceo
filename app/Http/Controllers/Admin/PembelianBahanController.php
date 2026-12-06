<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\PembelianBahan;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianBahanController extends Controller
{
    public function index()
    {
        $pembelians = PembelianBahan::with(['supplier', 'bahanBaku'])
            ->latest('tanggal_pembelian')
            ->latest('id')
            ->get();

        return view('admin.pembelian_bahan.index', compact('pembelians'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('nama')->get();
        $bahanBakus = BahanBaku::orderBy('nama')->get();

        return view('admin.pembelian_bahan.create', compact('suppliers', 'bahanBakus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'bahan_baku_id' => ['required', 'exists:bahan_baku,id'],
            'jumlah' => ['required', 'numeric', 'gt:0'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'tanggal_pembelian' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $totalHarga = (float) $validated['jumlah'] * (float) $validated['harga_satuan'];

            PembelianBahan::create([
                'supplier_id' => $validated['supplier_id'] ?? null,
                'bahan_baku_id' => $validated['bahan_baku_id'],
                'jumlah' => $validated['jumlah'],
                'harga_satuan' => $validated['harga_satuan'],
                'total_harga' => $totalHarga,
                'tanggal_pembelian' => $validated['tanggal_pembelian'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $bahan = BahanBaku::lockForUpdate()->findOrFail($validated['bahan_baku_id']);
            $bahan->stok = (float) $bahan->stok + (float) $validated['jumlah'];
            $bahan->save();
        });

        return redirect()
            ->route('admin.pembelian-bahan.index')
            ->with('success', 'Data pembelian bahan berhasil disimpan dan stok bahan baku bertambah.');
    }

    public function destroy(PembelianBahan $pembelianBahan)
    {
        DB::transaction(function () use ($pembelianBahan) {
            $bahan = BahanBaku::lockForUpdate()->find($pembelianBahan->bahan_baku_id);

            if ($bahan) {
                $stokBaru = (float) $bahan->stok - (float) $pembelianBahan->jumlah;
                $bahan->stok = max(0, $stokBaru);
                $bahan->save();
            }

            $pembelianBahan->delete();
        });

        return redirect()
            ->route('admin.pembelian-bahan.index')
            ->with('success', 'Data pembelian bahan dihapus dan stok bahan baku disesuaikan.');
    }
}
