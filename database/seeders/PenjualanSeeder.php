<?php

namespace Database\Seeders;

use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if(Penjualan::exists()){
            return;
        }
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $nota = [
            ['2026-10-16', 'SD',  'cash', [['Es Gabin Cookies and Cream', 6]]],
            ['2026-10-20', 'SD',  'cash', [['Es Gabin Cookies and Cream', 2], ['Es Gabin Strawberry', 3], ['Es Gabin Mangga', 2], ['Es Gabin Coklat', 2]]],
            ['2026-10-25', 'CFD', 'cash', [['Es Gabin Cookies and Cream', 1], ['Es Gabin Coklat', 3]]],
            ['2026-10-25', 'CFD', 'qris', [['Es Gabin Cookies and Cream', 1], ['Es Gabin Strawberry', 1]]],
        ];

        foreach ($nota as [$tanggal, $lokasi, $metode, $items]) {
            DB::transaction(function () use ($tanggal, $lokasi, $metode, $items, $admin) {
                $penjualan = Penjualan::create([
                    'user_id'      => $admin->id,
                    'tanggal'      => $tanggal,
                    'lokasi_jual'  => $lokasi,
                    'metode_bayar' => $metode,
                    'status_bayar' => 'lunas',
                    'total'        => 0,
                ]);

                $total = 0;

                foreach ($items as $item) {
                    $jumlah = $item[1];
                    $produk = Produk::where('nama', $item[0])->firstOrFail();
                    $harga  = $item[2] ?? $produk->harga;

                    $penjualan->details()->create([
                        'produk_id'    => $produk->id,
                        'jumlah'       => $jumlah,
                        'harga_satuan' => $harga,
                        'subtotal'     => $harga * $jumlah,
                    ]);

                    $total += $harga * $jumlah;
                }

                $penjualan->update(['total' => $total]);
            });
        }
    }
}
