<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = ['user_id', 'tanggal', 'lokasi_jual', 'metode_bayar', 'status_bayar', 'total'];
    protected $casts = ['tanggal' => 'date'];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function details(){
        return $this->hasMany(DetailPenjualan::class);
    }
}
