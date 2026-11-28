<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'suppliers';
    protected $fillable = ['nama', 'lokasi', 'kontak'];

    public function bahan(){
        return $this->hasMany(Bahan::class);
    }
}
