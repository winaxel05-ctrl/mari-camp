<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Ulasan;
use Illuminate\Support\Facades\Auth;

class PelangganController extends Controller
{
    public function dashboard()
    {
        abort_unless(Auth::user()?->role === 'pelanggan', 403);

        $pemesanans = Pemesanan::with([
            'details.produk',
            'pembayaran'
        ])
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

        $totalPemesanan = $pemesanans->count();

        $menungguKonfirmasi = $pemesanans
            ->where('status', 'menunggu_konfirmasi')
            ->count();

        $sedangDisewa = $pemesanans
            ->where('status', 'sedang_disewa')
            ->count();

        $pesananSelesai = $pemesanans
            ->where('status', 'selesai')
            ->count();

        // DATA ULASAN PELANGGAN
        $ulasans = Ulasan::where('user_id', Auth::id())
            ->whereIn('pemesanan_id', $pemesanans->pluck('id'))
            ->get()
            ->keyBy(function ($ulasan) {
                return $ulasan->pemesanan_id . '-' . $ulasan->produk_id;
            });

        return view('pelanggan.dashboard', compact(
            'pemesanans',
            'totalPemesanan',
            'menungguKonfirmasi',
            'sedangDisewa',
            'pesananSelesai',
            'ulasans'
        ));
    }
}
