<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'gambar',
        'nama_produk',
        'id_jenis',
        'deskripsi'
    ];

    public function jenis() {

        return $this->belongsTo(Jenis::class, 'id_jenis', 'id');

    }
}
