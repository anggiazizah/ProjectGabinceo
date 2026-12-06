<?php

namespace Database\Seeders;

use App\Models\Preorder;
use App\Models\PreorderDetail;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Data contoh agar daftar pre-order tidak kosong saat demo. Tidak mengubah stok. */
class PreorderSeeder extends Seeder
{
    public function run(): void
    {
        $pembeli = User::where('email', 'pembeli@esgabin.test')->first();
        $produk  = Produk::orderBy('id')->take(3)->get();

        if (!$pembeli || $produk->count() < 3 || Preorder::exists()) {
            return;
        }

        $contoh = [
            ['diajukan', 'transfer', 'belum_bayar', [[0, 3], [1, 2]]],
            ['ditolak',  'cod',      'belum_bayar', [[2, 5]]],
        ];

        foreach ($contoh as $i => [$status, $metode, $bayar, $baris]) {
            $po = Preorder::create([
                'user_id'       => $pembeli->id,
                'tanggal_pesan' => now()->toDateString(),
                'alamat_antar'  => 'Jl. Contoh No. ' . ($i + 1) . ', Surabaya',
                'tanggal_antar' => now()->addDays(2)->toDateString(),
                'jam_antar'     => '10:00',
                'status'        => $status,
                'metode_bayar'  => $metode,
                'status_bayar'  => $bayar,
                'catatan_admin' => $status === 'ditolak' ? 'Jadwal antar penuh, silakan pilih tanggal lain.' : null,
            ]);

            $total = 0;
            foreach ($baris as [$idx, $qty]) {
                $p = $produk[$idx];
                PreorderDetail::create([
                    'preorder_id' => $po->id,
                    'produk_id'   => $p->id,
                    'qty'         => $qty,
                    'harga'       => $p->harga,
                    'subtotal'    => $p->harga * $qty,
                ]);
                $total += $p->harga * $qty;
            }

            $po->update([
                'total' => $total,
                'kode'  => 'PO' . now()->format('ymd') . '-' . str_pad($po->id, 4, '0', STR_PAD_LEFT),
            ]);
        }
    }
}
