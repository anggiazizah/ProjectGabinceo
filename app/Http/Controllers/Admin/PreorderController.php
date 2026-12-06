<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\Preorder;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PreorderController extends Controller
{
    public function index(Request $request)
    {
        $preorder = Preorder::with('user')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->bayar, fn ($q, $b) => $q->where('status_bayar', $b))
            ->when($request->q, function ($query, $q) {
                $like = '%' . mb_strtolower($q) . '%';
                $query->where(function ($w) use ($like) {
                    $w->whereRaw('LOWER(kode) LIKE ?', [$like])
                        ->orWhereHas('user', fn ($u) => $u->whereRaw('LOWER(name) LIKE ?', [$like]));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.preorder.index', compact('preorder'));
    }

    public function show(Preorder $preorder)
    {
        $preorder->load('details.produk', 'user', 'diprosesOleh');

        return view('admin.preorder.show', compact('preorder'));
    }

    /** Setujui: stok produk berkurang. Semua dalam satu transaksi database. */
    public function setujui(Preorder $preorder)
    {
        try {
            DB::transaction(function () use ($preorder) {
                $po = Preorder::with('details')->lockForUpdate()->findOrFail($preorder->id);

                if ($po->status !== 'diajukan') {
                    throw new RuntimeException('Pre-order ini sudah diproses sebelumnya.');
                }

                foreach ($po->details as $d) {
                    $produk = Produk::lockForUpdate()->findOrFail($d->produk_id);

                    if ($produk->stok < $d->qty) {
                        throw new RuntimeException(
                            "Stok {$produk->nama} tidak cukup (tersisa {$produk->stok}, diminta {$d->qty})."
                        );
                    }

                    $produk->decrement('stok', $d->qty);
                }

                $po->update([
                    'status'        => 'disetujui',
                    'diproses_oleh' => auth()->id(),
                    'diproses_pada' => now(),
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', 'Pre-order disetujui dan stok produk sudah dikurangi.');
    }

    public function tolak(Request $request, Preorder $preorder)
    {
        $request->validate([
            'catatan_admin' => ['required', 'string', 'max:500'],
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi.',
        ]);

        if ($preorder->status !== 'diajukan') {
            return back()->with('error', 'Pre-order ini sudah diproses sebelumnya.');
        }

        $preorder->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
            'diproses_oleh' => auth()->id(),
            'diproses_pada' => now(),
        ]);

        return back()->with('status', 'Pre-order ditolak.');
    }

    /**
     * Selesai diantar: status jadi 'diantar' dan pesanan dicatat sebagai Penjualan.
     * Stok TIDAK dikurangi lagi di sini karena sudah dikurangi saat pre-order disetujui.
     */
    public function diantar(Preorder $preorder)
    {
        try {
            DB::transaction(function () use ($preorder) {
                $po = Preorder::with('details')->lockForUpdate()->findOrFail($preorder->id);

                if ($po->status !== 'disetujui') {
                    throw new RuntimeException('Hanya pre-order yang sudah disetujui yang bisa ditandai selesai diantar.');
                }

                // COD: pembayaran diterima saat barang sampai.
                $statusBayar = $po->metode_bayar === 'cod' ? 'lunas' : $po->status_bayar;

                $po->update(['status' => 'diantar', 'status_bayar' => $statusBayar]);

                $penjualan = Penjualan::create([
                    'user_id'      => auth()->id(),            // admin yang menyelesaikan
                    'pembeli_id'   => $po->user_id,            // pembeli pemesan
                    'preorder_id'  => $po->id,
                    'tanggal'      => now()->toDateString(),
                    'lokasi_jual'  => 'Pre-order (diantar)',
                    'metode_bayar' => $po->metode_bayar === 'cod' ? 'cash' : $po->metode_bayar,
                    'status_bayar' => $statusBayar === 'lunas' ? 'lunas' : 'belum_lunas',
                    'total'        => $po->details->sum('subtotal'),
                ]);

                foreach ($po->details as $d) {
                    $penjualan->details()->create([
                        'produk_id'    => $d->produk_id,
                        'jumlah'       => $d->qty,
                        'harga_satuan' => $d->harga,
                        'subtotal'     => $d->subtotal,
                    ]);
                }
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', 'Pre-order selesai diantar dan tercatat di Penjualan.');
    }

    public function pembayaran(Request $request, Preorder $preorder)
    {
        $request->validate(['aksi' => ['required', 'in:lunas,tolak']]);

        if ($preorder->status_bayar !== 'menunggu_verifikasi') {
            return back()->with('error', 'Tidak ada bukti pembayaran yang menunggu verifikasi.');
        }

        $preorder->update([
            'status_bayar' => $request->aksi === 'lunas' ? 'lunas' : 'ditolak',
        ]);

        // Kalau pesanan ini sudah tercatat sebagai penjualan, samakan status bayarnya.
        if ($request->aksi === 'lunas') {
            Penjualan::where('preorder_id', $preorder->id)->update(['status_bayar' => 'lunas']);
        }

        return back()->with('status', $request->aksi === 'lunas'
            ? 'Pembayaran diverifikasi lunas.'
            : 'Bukti pembayaran ditolak, pembeli diminta mengunggah ulang.');
    }
}
