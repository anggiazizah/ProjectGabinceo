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
        $admin = User::where('email', 'admin@esgabin.test')->firstOrFail();

        $namaProduk = [
            'Cookies & Cream' => 'Es Gabin Cookies and Cream',
            'Strawberry' => 'Es Gabin Strawberry',
            'Mango' => 'Es Gabin Mangga',
            'Chocolatte' => 'Es Gabin Coklat',
        ];

        $nota = [
            ['tanggal' => '2026-10-16', 'lokasi' => 'SD', 'metode' => 'cash',
             'items' => [
                ['Cookies & Cream', 10000, 6],
            ]],
            ['tanggal' => '2026-10-20', 'lokasi' => 'SD', 'metode' => 'cash',
             'items' => [
                ['Cookies & Cream', 8000, 2],
                ['Strawberry', 10000, 3],
                ['Mango', 10000, 2],
                ['Chocolatte', 10000, 2],
            ]],
            ['tanggal' => '2026-10-25', 'lokasi' => 'CFD', 'metode' => 'cash',
             'items' => [
                ['Cookies & Cream', 10000, 1],
                ['Chocolatte', 10000, 3],
            ]],
            ['tanggal' => '2026-10-25', 'lokasi' => 'CFD', 'metode' => 'qris',
             'items' => [
                ['Cookies & Cream', 10000, 1],
                ['Strawberry', 10000, 1],
            ]],
        ];

        foreach ($nota as $n) {
            DB::transaction(function () use ($n, $admin, $namaProduk) {
                $penjualan = Penjualan::create([
                    'user_id' => $admin->id,
                    'tanggal' => $n['tanggal'],
                    'lokasi_jual' => $n['lokasi'],
                    'metode_bayar' => $n['metode'],
                    'status_bayar' => 'lunas',
                    'total' => 0,
                ]);

                $total = 0;

                foreach ($n['items'] as [$varian, $harga, $jumlah]) {
                    $produk   = Produk::where('nama', $namaProduk[$varian])->firstOrFail();
                    $subtotal = $harga * $jumlah;

                    $penjualan->details()->create([
                        'produk_id' => $produk->id,
                        'jumlah' => $jumlah,
                        'harga_satuan' => $harga,
                        'subtotal' => $subtotal,
                    ]);

                    $total += $subtotal;
                }

                $penjualan->update(['total' => $total]);
            });
        }
    }
}
