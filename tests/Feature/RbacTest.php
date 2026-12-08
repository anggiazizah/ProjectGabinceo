<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuatUser;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase, BuatUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_guest_diarahkan_ke_login_saat_buka_halaman_admin(): void
    {
        $this->get('/admin/produk')->assertRedirect('/login');
    }

    public function test_pembeli_tidak_boleh_masuk_halaman_admin(): void
    {
        $pembeli = $this->buatUser('pembeli');

        $this->actingAs($pembeli)
            ->get('/admin/produk')
            ->assertRedirect(route('pembeli.dashboard'));
    }

    public function test_admin_boleh_membuka_halaman_produk(): void
    {
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)->get('/admin/produk')->assertOk();
    }

    public function test_admin_tidak_boleh_masuk_halaman_pembeli(): void
    {
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)
            ->get(route('pembeli.dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    }
}
