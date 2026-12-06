<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\Produk;
use App\Models\Produksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProduksiController extends Controller
{
    public function index()
    {
        $produksis = Produksi::with(['produk', 'bahanBaku'])
            ->latest('tanggal_produksi')
            ->latest('id')
            ->get();

        return view('admin.produksi.index', compact('produksis'));
    }

    public function create()
    {
        $produks = Produk::orderBy('nama')->get();
        $bahanBakus = BahanBaku::orderBy('nama')->get();

        return view('admin.produksi.create', compact('produks', 'bahanBakus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => ['required', 'exists:produk,id'],
            'bahan_baku_id' => ['required', 'exists:bahan_baku,id'],
            'jumlah_bahan_digunakan' => ['required', 'numeric', 'gt:0'],
            'jumlah_hasil_produk' => ['required', 'integer', 'gt:0'],
            'tanggal_produksi' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $bahan = BahanBaku::lockForUpdate()->findOrFail($validated['bahan_baku_id']);
            $produk = Produk::lockForUpdate()->findOrFail($validated['produk_id']);

            $dipakai = (float) $validated['jumlah_bahan_digunakan'];
            $hasil = (int) $validated['jumlah_hasil_produk'];

            if ((float) $bahan->stok < $dipakai) {
                throw ValidationException::withMessages([
                    'jumlah_bahan_digunakan' => "Stok bahan baku {$bahan->nama} tidak cukup (tersedia: {$bahan->stok}).",
                ]);
            }

            $bahan->stok = (float) $bahan->stok - $dipakai;
            $bahan->save();

            $produk->stok = (int) $produk->stok + $hasil;
            $produk->save();

            Produksi::create([
                'produk_id' => $validated['produk_id'],
                'bahan_baku_id' => $validated['bahan_baku_id'],
                'jumlah_bahan_digunakan' => $dipakai,
                'jumlah_hasil_produk' => $hasil,
                'tanggal_produksi' => $validated['tanggal_produksi'],
                'catatan' => $validated['catatan'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.produksi.index')
            ->with('success', 'Data produksi berhasil disimpan, stok bahan baku berkurang, dan stok produk bertambah.');
    }

    public function destroy(Produksi $produksi)
    {
        DB::transaction(function () use ($produksi) {
            $bahan = BahanBaku::lockForUpdate()->find($produksi->bahan_baku_id);
            $produk = Produk::lockForUpdate()->find($produksi->produk_id);

            if ($bahan) {
                $bahan->stok = (float) $bahan->stok + (float) $produksi->jumlah_bahan_digunakan;
                $bahan->save();
            }

            if ($produk) {
                $produk->stok = max(0, (int) $produk->stok - (int) $produksi->jumlah_hasil_produk);
                $produk->save();
            }

            $produksi->delete();
        });

        return redirect()
            ->route('admin.produksi.index')
            ->with('success', 'Data produksi dihapus dan stok dikembalikan.');
    }
}
