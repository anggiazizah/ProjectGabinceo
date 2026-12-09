<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produksi extends Model
{
    protected $table = 'produksis';

    protected $fillable = [
        'produk_id',
        'bahan_baku_id',
        'jumlah_bahan_digunakan',
        'jumlah_hasil_produk',
        'tanggal_produksi',
        'catatan',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class);
    }
}
