<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'user_id', 'pembeli_id', 'preorder_id',
        'tanggal', 'lokasi_jual', 'metode_bayar', 'status_bayar', 'total',
    ];
    protected $casts = ['tanggal' => 'date'];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function pembeli(){
        return $this->belongsTo(User::class, 'pembeli_id');
    }

    public function preorder(){
        return $this->belongsTo(Preorder::class);
    }

    public function details(){
        return $this->hasMany(DetailPenjualan::class);
    }

    public function getLabelMetodeAttribute(): string
    {
        return match ($this->metode_bayar) {
            'qris'     => 'QRIS',
            'transfer' => 'Transfer',
            default    => 'Cash',
        };
    }
}
