<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class BahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        $bahan = [
            ['Biskuit gabin',   'pcs',   400, 100, 'Biskuit wafer pembungkus es krim',            'Eishop'],
            ['Whipping Cream', 'liter', 12,  5,   'Isian dasar semua varian',                    'Toko Sinar Terang Regency'],
            ['Susu cair',       'liter', 8,   3,   null,                                          'Indomaret'],
            ['Selai strawberry', 'botol', 4,  2,   null,                                          'Toko Delapan'],
            ['Bubuk matcha',    'gram',  500, 200, null,                                          'Nutrifarm'],
            ['Bubuk coklat',    'gram',  800, 300, null,                                          'Indomaret'],
            ['Bubuk ube',       'gram',  150, 200, 'Sengaja di bawah minimum untuk demo peringatan', 'Alfamart'],
            ['Keju parut',      'gram',  600, 250, null,                                          'Toko Delapan'],
            ['Gula pasir',      'kg',    5,   2,   null,                                          'Indomaret'],
            ['Plastik kemasan', 'pcs',   300, 100, null,                                          'Toko Delapan'],
        ];

        foreach ($bahan as [$nama, $satuan, $stok, $min, $ket, $namaSupplier]) {
            BahanBaku::updateOrCreate(
                ['nama' => $nama],
                [
                    'satuan'       => $satuan,
                    'stok'         => $stok,
                    'stok_minimum' => $min,
                    'keterangan'   => $ket,
                    'supplier_id'  => Supplier::where('nama', $namaSupplier)->value('id'),
                ]
            );
        }
    }
}
