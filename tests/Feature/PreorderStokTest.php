<?php

namespace Tests\Feature;

use App\Models\Preorder;
use App\Models\PreorderDetail;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuatUser;
use Tests\TestCase;

class PreorderStokTest extends TestCase
{
    use RefreshDatabase, BuatUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function buatPreorder(int $stokProduk, int $qty): array
    {
        $pembeli = $this->buatUser('pembeli');
        $produk  = Produk::create(['nama' => 'Es Gabin Mangga', 'harga' => 10000, 'stok' => $stokProduk]);

        $po = Preorder::create([
            'user_id'       => $pembeli->id,
            'tanggal_pesan' => now()->toDateString(),
            'alamat_antar'  => 'Jl. Contoh 1',
            'tanggal_antar' => now()->addDay()->toDateString(),
            'jam_antar'     => '10:00',
            'status'        => 'diajukan',
            'metode_bayar'  => 'cod',
            'status_bayar'  => 'belum_bayar',
            'total'         => 10000 * $qty,
        ]);

        PreorderDetail::create([
            'preorder_id' => $po->id,
            'produk_id'   => $produk->id,
            'qty'         => $qty,
            'harga'       => 10000,
            'subtotal'    => 10000 * $qty,
        ]);

        return [$po, $produk];
    }

    public function test_setujui_mengurangi_stok_dan_mengubah_status(): void
    {
        [$po, $produk] = $this->buatPreorder(stokProduk: 10, qty: 3);
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)->patch(route('admin.preorder.setujui', $po));

        $this->assertSame(7, $produk->fresh()->stok);
        $this->assertSame('disetujui', $po->fresh()->status);
    }

    public function test_setujui_gagal_kalau_stok_tidak_cukup(): void
    {
        [$po, $produk] = $this->buatPreorder(stokProduk: 2, qty: 5);
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)->patch(route('admin.preorder.setujui', $po));

        $this->assertSame(2, $produk->fresh()->stok);          // stok tidak berubah
        $this->assertSame('diajukan', $po->fresh()->status);   // status tetap
    }

    public function test_setujui_dua_kali_tidak_mengurangi_stok_dua_kali(): void
    {
        [$po, $produk] = $this->buatPreorder(stokProduk: 10, qty: 3);
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)->patch(route('admin.preorder.setujui', $po));
        $this->actingAs($admin)->patch(route('admin.preorder.setujui', $po));

        $this->assertSame(7, $produk->fresh()->stok);
    }

    public function test_pembeli_lain_tidak_boleh_melihat_preorder_orang_lain(): void
    {
        [$po] = $this->buatPreorder(stokProduk: 10, qty: 1);
        $pembeliLain = $this->buatUser('pembeli');

        $this->actingAs($pembeliLain)
            ->get(route('pembeli.preorder.show', $po))
            ->assertForbidden();
    }
}
