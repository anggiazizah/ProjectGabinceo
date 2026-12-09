<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    protected $table = 'penjualan_details';
    protected $fillable = ['penjualan_id', 'produk_id', 'jumlah', 'harga_satuan', 'subtotal'];

    public function penjualan(){
        return $this->belongsTo(Penjualan::class);
    }
    public function produk(){
        return $this->belongsTo(Produk::class);
    }
}
