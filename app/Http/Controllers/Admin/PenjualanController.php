<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = Penjualan::with('user', 'pembeli')->when($request->q, function ($query, $q){
            $query->whereRaw('LOWER(lokasi_jual) LIKE ?', ['%' . mb_strtolower($q) . '%']);
        })
        ->orderByDesc('tanggal')
        ->orderByDesc('id')
        ->paginate(10)
        ->withQueryString();

        return view('admin.penjualan.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produk = Produk::where('stok', '>', 0)->orderBy('nama')->get();
        return view('admin.penjualan.create', compact('produk'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'lokasi_jual' => 'required|string|max:100',
            'metode_bayar' => 'required|in:cash,qris',
            'status_bayar' => 'required|in:lunas,belum_lunas',
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|distinct|exists:produk,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ], [
            'tanggal.required' => 'Tanggal wajib diisi',
            'tanggal.date' => 'Format tanggal tidak valid',
            'lokasi_jual.required' => 'Lokasi jual wajib diisi',
            'lokasi_jual.max' => 'Lokasi jual maksimal 100 karakter',
            'metode_bayar.required' => 'Metode pembayaran wajib dipilih',
            'metode_bayar.in' => 'Metode pembayaran harus Cash atau QRIS',
            'status_bayar.required' => 'Status pembayaran wajib dipilih',
            'status_bayar.in' => 'Status harus Lunas atau Belum lunas',
            'items.required' => 'Tambahkan minimal satu produk',
            'items.min' => 'Tambahkan minimal satu produk',
            'items.*.produk_id.required' => 'Pilih produk pada setiap baris',
            'items.*.produk_id.distinct' => 'Produk yang sama tidak boleh dipilih dua kali',
            'items.*.produk_id.exists' => 'Produk tidak ditemukan',
            'items.*.jumlah.required' => 'Jumlah wajib diisi pada setiap baris',
            'items.*.jumlah.integer' => 'Jumlah harus berupa angka',
            'items.*.jumlah.min' => 'Jumlah minimal 1',
        ]);
        $penjualan = DB::transaction(function () use ($validated) {
            $penjualan = Penjualan::create([
                'user_id' => Auth::id(),
                'tanggal' => $validated['tanggal'],
                'lokasi_jual' => $validated['lokasi_jual'],
                'metode_bayar' => $validated['metode_bayar'],
                'status_bayar' => $validated['status_bayar'],
                'total' => 0,
            ]);

            $total = 0;

            foreach ($validated['items'] as $item) {
                $produk = Produk::lockForUpdate()->findOrFail($item['produk_id']);

                if ($produk->stok < $item['jumlah']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$produk->nama} tidak cukup (sisa {$produk->stok}).",
                    ]);
                }

                $subtotal = $produk->harga * $item['jumlah'];

                $penjualan->details()->create([
                    'produk_id' => $produk->id,
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $produk->harga,
                    'subtotal' => $subtotal,
                ]);

                $produk->decrement('stok', $item['jumlah']);
                $total += $subtotal;
            }

            $penjualan->update(['total' => $total]);

            return $penjualan;
        });

        return redirect()->route('penjualan.show', $penjualan->id)
            ->with('status', 'Penjualan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $penjualan = Penjualan::with('user', 'pembeli', 'preorder', 'details.produk')->findOrFail($id);
        return view('admin.penjualan.show', compact('penjualan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $p = Penjualan::findOrFail($id);
        if ($p->preorder_id) {
            return redirect()->route('penjualan.show', $p->id)
                ->with('error', 'Penjualan dari pre-order dikelola lewat halaman Pre-Order, jadi tidak bisa diubah di sini.');
        }
        return view('admin.penjualan.edit', compact('p'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $p = Penjualan::findOrFail($id);
        if ($p->preorder_id) {
            return redirect()->route('penjualan.show', $p->id)
                ->with('error', 'Penjualan dari pre-order dikelola lewat halaman Pre-Order, jadi tidak bisa diubah di sini.');
        }
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'lokasi_jual' => 'required|string|max:100',
            'metode_bayar' => 'required|in:cash,qris',
            'status_bayar' => 'required|in:lunas,belum_lunas',
        ], [
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'lokasi_jual.required' => 'Lokasi jual wajib diisi.',
            'lokasi_jual.max' => 'Lokasi jual maksimal 100 karakter.',
            'metode_bayar.required' => 'Metode pembayaran wajib dipilih.',
            'metode_bayar.in' => 'Metode pembayaran harus Cash atau QRIS.',
            'status_bayar.required' => 'Status pembayaran wajib dipilih.',
            'status_bayar.in' => 'Status harus Lunas atau Belum lunas.',
        ]);
        $p->update($validated);
        return redirect()->route('penjualan.show', $p->id)->with('status', 'data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $p = Penjualan::with('details')->findOrFail($id);
        if ($p->preorder_id) {
            return back()->with('error', 'Penjualan dari pre-order dikelola lewat halaman Pre-Order, jadi tidak bisa diubah di sini.');
        }
        try {
            DB::transaction(function () use ($p) {
                foreach ($p->details as $d) {
                    Produk::where('id', $d->produk_id)->increment('stok', $d->jumlah);
                }
                $p->delete();
            });
        } catch (QueryException $e) {
            return back()->with('error', 'Penjualan tidak bisa dihapus.');
        }
        return redirect()->route('penjualan.index')->with('status', 'data berhasil dihapus dan stok dikembalikan');
    }
}
