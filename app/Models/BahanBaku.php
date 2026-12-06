<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BahanBaku extends Model
{
    protected $table    = 'bahan_baku';
    protected $fillable = ['nama', 'satuan', 'stok', 'stok_minimum', 'keterangan', 'supplier_id'];

    protected function casts(): array
    {
        return ['stok' => 'float', 'stok_minimum' => 'float'];
    }

    public function getMenipisAttribute(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }

    /**
     * Cek apakah bahan sudah dipakai transaksi (T3 Pembelian Bahan, T4 Produksi).
     * Nama tabel/kolom perlu disamakan dengan migration Yuli.
     */
    public function sudahDipakai(): bool
    {
        $tabel = ['pembelian_bahan_detail', 'produksi_detail'];

        foreach ($tabel as $t) {
            if (Schema::hasTable($t)
                && Schema::hasColumn($t, 'bahan_baku_id')
                && DB::table($t)->where('bahan_baku_id', $this->id)->exists()) {
                return true;
            }
        }

        return false;
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
