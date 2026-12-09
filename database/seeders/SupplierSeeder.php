<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $toko = [
            ['nama' => 'Toko Delapan', 'lokasi' => 'Jl.Pucang Anom Timur', 'kontak' => '082146215007'],
            ['nama' => 'Indomaret', 'lokasi' => 'Gubeng tetot tetot', 'kontak' => null],
            ['nama' => 'Alfamart', 'lokasi' => 'Dharmawangsa', 'kontak' => null],
            ['nama' => 'Pasar Buah', 'lokasi' => 'Jl. Pucang Anom', 'kontak' => null],
            ['nama' => 'Eishop', 'lokasi' => null, 'kontak' => '085607341005'],
            ['nama' => 'Nutrifarm', 'lokasi' => 'shopee', 'kontak' => null],
            ['nama' => 'Loyang.id', 'lokasi' => 'shopee', 'kontak' => null],
            ['nama' => 'TDK online', 'lokasi' => 'shopee', 'kontak' => null],
            ['nama' => 'Toko Sinar Terang Regency', 'lokasi' => 'shopee', 'kontak' => null],
            ['nama' => 'Fisan.id', 'lokasi' => 'shopee', 'kontak' => null],
            ['nama' => 'Digimediaku', 'lokasi' => 'shopee', 'kontak' => null],
            ['nama' => 'Elektronil.store', 'lokasi' => 'shopee', 'kontak' => null],
        ];

        foreach ($toko as $t){
            Supplier::firstOrCreate(
                ['nama' => $t['nama']],
                ['lokasi' => $t['lokasi'], 'kontak' => $t['kontak']],
            );
        }
    }
}
