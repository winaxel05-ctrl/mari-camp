<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produks';

    protected $fillable = [
        'nama',
        'kategori',
        'deskripsi',
        'harga',
        'stok',
        'rating',
        'ulasan',
        'gambar',
    ];

    protected $casts = [
        'harga' => 'integer',
        'stok' => 'integer',
        'rating' => 'decimal:1',
        'ulasan' => 'integer',
    ];

    // RELASI ULASAN PELANGGAN
    public function daftarUlasan()
    {
        return $this->hasMany(Ulasan::class, 'produk_id');
    }
}
