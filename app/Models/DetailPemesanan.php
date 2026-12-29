<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class DetailPemesanan extends Model
{
    protected $table = 'detail_pemesanans';

    protected $fillable = [
        'pemesanan_id',
        'produk_id',
        'nama_produk',
        'jumlah',
        'harga',
        'subtotal',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}

