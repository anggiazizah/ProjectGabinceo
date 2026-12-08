<?php

namespace Tests\Feature;

use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuatUser;
use Tests\TestCase;

class ProdukTest extends TestCase
{
    use RefreshDatabase, BuatUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_admin_bisa_menambah_produk(): void
    {
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)->post('/admin/produk', [
            'nama'  => 'Es Gabin Vanilla',
            'harga' => 10000,
            'stok'  => 5,
        ])->assertRedirect();

        $this->assertDatabaseHas('produk', ['nama' => 'Es Gabin Vanilla', 'harga' => 10000]);
    }

    public function test_harga_negatif_ditolak(): void
    {
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)->post('/admin/produk', [
            'nama'  => 'Es Gabin Vanilla',
            'harga' => -1,
            'stok'  => 5,
        ])->assertSessionHasErrors('harga');

        $this->assertDatabaseCount('produk', 0);
    }

    public function test_nama_produk_wajib_diisi(): void
    {
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)->post('/admin/produk', [
            'harga' => 10000,
            'stok'  => 5,
        ])->assertSessionHasErrors('nama');
    }
}
