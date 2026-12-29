<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Produk;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $totalProduk = Produk::count();

        $totalPelanggan = User::where(
            'role', 'pelanggan'
        )->count();

        $totalPemesanan = Pemesanan::count();

        $menungguKonfirmasi = Pemesanan::where(
            'status', 'menunggu_konfirmasi'
        )->count();

        $menungguVerifikasi = Pembayaran::where(
            'status_pembayaran', 'menunggu_verifikasi'
        )->count();

        $sedangDisewa = Pemesanan::where(
            'status', 'sedang_disewa'
        )->count();

        $pesananSelesai = Pemesanan::where(
            'status', 'selesai'
        )->count();

        $totalPendapatan = Pembayaran::where(
            'status_pembayaran', 'lunas'
        )->sum('jumlah_bayar');

        $pemesananTerbaru = Pemesanan::with([
            'details',
            'pembayaran'
        ])->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalPelanggan',
            'totalPemesanan',
            'menungguKonfirmasi',
            'menungguVerifikasi',
            'sedangDisewa',
            'pesananSelesai',
            'totalPendapatan',
            'pemesananTerbaru'
        ));
    }
}

