<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PreorderDetail extends Model
{
    protected $table    = 'preorder_detail';
    protected $fillable = ['preorder_id', 'produk_id', 'qty', 'harga', 'subtotal'];

    public function preorder()
    {
        return $this->belongsTo(Preorder::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
