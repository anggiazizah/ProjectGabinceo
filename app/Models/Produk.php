<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table    = 'produk';
    protected $fillable = ['nama', 'deskripsi', 'harga', 'stok', 'foto'];

    public function preorderDetail()
    {
        return $this->hasMany(PreorderDetail::class);
    }

}
