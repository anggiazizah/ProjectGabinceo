<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Preorder;
use App\Models\PreorderDetail;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PreorderController extends Controller
{
    public function index()
    {
        $preorder = Preorder::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('pembeli.preorder.index', compact('preorder'));
    }

    public function create()
    {
        $produk = Produk::orderBy('nama')->get();

        return view('pembeli.preorder.create', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alamat_antar'  => ['required', 'string', 'max:500'],
            'tanggal_antar' => ['required', 'date', 'after_or_equal:today'],
            'jam_antar'     => ['required', 'date_format:H:i'],
            'metode_bayar'  => ['required', 'in:transfer,qris,cod'],
            'catatan'       => ['nullable', 'string', 'max:500'],
            'items'         => ['required', 'array'],
            'items.*'       => ['nullable', 'integer', 'min:0', 'max:1000'],
        ], [
            'alamat_antar.required'         => 'Alamat antar wajib diisi.',
            'tanggal_antar.required'        => 'Tanggal antar wajib diisi.',
            'tanggal_antar.after_or_equal'  => 'Tanggal antar tidak boleh sebelum hari ini.',
            'jam_antar.required'            => 'Jam antar wajib diisi.',
            'jam_antar.date_format'         => 'Format jam antar tidak valid.',
            'metode_bayar.required'         => 'Pilih metode pembayaran.',
            'metode_bayar.in'               => 'Metode pembayaran tidak valid.',
            'items.required'                => 'Pilih minimal satu produk.',
            'items.*.integer'               => 'Jumlah harus berupa angka bulat.',
        ]);

        // items[produk_id] => qty ; buang yang 0
        $items = collect($request->input('items', []))
            ->map(fn ($qty) => (int) $qty)
            ->filter(fn ($qty) => $qty > 0);

        if ($items->isEmpty()) {
            return back()->withErrors(['items' => 'Pilih minimal satu produk dengan jumlah lebih dari 0.'])->withInput();
        }

        $produk = Produk::whereIn('id', $items->keys())->get()->keyBy('id');

        foreach ($items as $id => $qty) {
            $p = $produk->get($id);
            if (!$p) {
                return back()->withErrors(['items' => 'Ada produk yang tidak ditemukan.'])->withInput();
            }
            if ($qty > $p->stok) {
                return back()->withErrors(['items' => "Stok {$p->nama} hanya tersisa {$p->stok}."])->withInput();
            }
        }

        $preorder = DB::transaction(function () use ($request, $items, $produk) {
            $po = Preorder::create([
                'user_id'       => auth()->id(),
                'tanggal_pesan' => now()->toDateString(),
                'alamat_antar'  => $request->alamat_antar,
                'tanggal_antar' => $request->tanggal_antar,
                'jam_antar'     => $request->jam_antar,
                'catatan'       => $request->catatan,
                'metode_bayar'  => $request->metode_bayar,
                'status'        => 'diajukan',
                'status_bayar'  => 'belum_bayar',
            ]);

            $total = 0;
            foreach ($items as $id => $qty) {
                $harga    = $produk[$id]->harga;
                $subtotal = $harga * $qty;

                PreorderDetail::create([
                    'preorder_id' => $po->id,
                    'produk_id'   => $id,
                    'qty'         => $qty,
                    'harga'       => $harga,
                    'subtotal'    => $subtotal,
                ]);

                $total += $subtotal;
            }

            $po->update([
                'total' => $total,
                'kode'  => 'PO' . now()->format('ymd') . '-' . str_pad($po->id, 4, '0', STR_PAD_LEFT),
            ]);

            return $po;
        });

        return redirect()->route('pembeli.preorder.show', $preorder)
            ->with('status', 'Pre-order berhasil diajukan. Silakan tunggu persetujuan admin.');
    }

    public function show(Preorder $preorder)
    {
        $this->pastikanMilik($preorder);
        $preorder->load('details.produk');

        return view('pembeli.preorder.show', compact('preorder'));
    }

    public function uploadBukti(Request $request, Preorder $preorder)
    {
        $this->pastikanMilik($preorder);

        if (!$preorder->bolehUploadBukti()) {
            return back()->with('error', 'Bukti pembayaran tidak dapat diunggah untuk pesanan ini.');
        }

        $request->validate([
            'bukti_bayar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'bukti_bayar.required' => 'Pilih file bukti pembayaran.',
            'bukti_bayar.image'    => 'File harus berupa gambar.',
            'bukti_bayar.max'      => 'Ukuran file maksimal 2 MB.',
        ]);

        if ($preorder->bukti_bayar) {
            Storage::disk('public')->delete($preorder->bukti_bayar);
        }

        $preorder->update([
            'bukti_bayar'  => $request->file('bukti_bayar')->store('bukti', 'public'),
            'status_bayar' => 'menunggu_verifikasi',
        ]);

        return back()->with('status', 'Bukti pembayaran terkirim. Admin akan memverifikasi.');
    }

    /** Pembeli hanya boleh melihat/mengubah pesanan miliknya sendiri. */
    private function pastikanMilik(Preorder $preorder): void
    {
        abort_unless($preorder->user_id === auth()->id(), 403);
    }
}
