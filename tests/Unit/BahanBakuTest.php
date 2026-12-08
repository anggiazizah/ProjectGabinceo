<?php

namespace Tests\Unit;

use App\Models\BahanBaku;
use PHPUnit\Framework\TestCase;

class BahanBakuTest extends TestCase
{
    public function test_menipis_true_kalau_stok_sama_atau_di_bawah_minimum(): void
    {
        $this->assertTrue((new BahanBaku(['stok' => 3, 'stok_minimum' => 5]))->menipis);
        $this->assertTrue((new BahanBaku(['stok' => 5, 'stok_minimum' => 5]))->menipis);
    }

    public function test_menipis_false_kalau_stok_di_atas_minimum(): void
    {
        $this->assertFalse((new BahanBaku(['stok' => 6, 'stok_minimum' => 5]))->menipis);
    }
}
