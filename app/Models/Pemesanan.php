<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanans';

    protected $fillable = [
        'user_id',
        'kode_pemesanan',
        'nama_pelanggan',
        'no_hp',
        'alamat',
        'tanggal_pengambilan',
        'tanggal_pengembalian',
        'durasi',
        'subtotal',
        'total_harga',
        'catatan',
        'status',
    ];

    protected $casts = [
        'tanggal_pengambilan' => 'date',
        'tanggal_pengembalian' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(DetailPemesanan::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}
