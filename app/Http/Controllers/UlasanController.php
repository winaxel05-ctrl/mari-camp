<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use App\Models\Produk;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UlasanController extends Controller
{
    // SIMPAN ULASAN PELANGGAN
    public function store(Request $request)
    {
        abort_unless(Auth::user()?->role === 'pelanggan', 403);

        $request->validate([
            'pemesanan_id' => 'required|exists:pemesanans,id',
            'produk_id' => 'required|exists:produks,id',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:1000',
        ]);

        return DB::transaction(function () use ($request) {

            // PERIKSA KEPEMILIKAN PEMESANAN
            $pemesanan = Pemesanan::where('id', $request->pemesanan_id)
                ->where('user_id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            // PENYEWAAN HARUS SUDAH SELESAI
            if ($pemesanan->status !== 'selesai') {
                return back()->with(
                    'error',
                    'Ulasan hanya dapat diberikan setelah penyewaan selesai.'
                );
            }

            // PERIKSA STATUS PEMBAYARAN
            if ($pemesanan->pembayaran?->status_pembayaran !== 'lunas') {
                return back()->with(
                    'error',
                    'Pembayaran harus lunas sebelum memberikan ulasan.'
                );
            }

            // PERIKSA PRODUK DALAM PEMESANAN
            $produkDisewa = $pemesanan->details()
                ->where('produk_id', $request->produk_id)
                ->exists();

            if (!$produkDisewa) {
                return back()->with(
                    'error',
                    'Produk tidak terdapat dalam pemesanan Anda.'
                );
            }

            // KUNCI DATA PRODUK
            $produk = Produk::whereKey($request->produk_id)
                ->lockForUpdate()
                ->firstOrFail();

            // CEGAH ULASAN GANDA
            $sudahDiulas = Ulasan::where(
                'pemesanan_id', $pemesanan->id
            )->where(
                'produk_id', $produk->id
            )->exists();

            if ($sudahDiulas) {
                return back()->with(
                    'error',
                    'Anda sudah memberikan ulasan untuk produk ini.'
                );
            }

            // SIMPAN ULASAN
            Ulasan::create([
                'user_id' => Auth::id(),
                'pemesanan_id' => $pemesanan->id,
                'produk_id' => $produk->id,
                'rating' => $request->rating,
                'komentar' => $request->komentar,
            ]);

            // HITUNG RATA-RATA RATING
            $rataRating = Ulasan::where('produk_id', $produk->id)
                ->avg('rating');

            // HITUNG JUMLAH ULASAN
            $jumlahUlasan = Ulasan::where('produk_id', $produk->id)
                ->count();

            // UPDATE RATING PRODUK
            $produk->update([
                'rating' => round($rataRating, 1),
                'ulasan' => $jumlahUlasan,
            ]);

            return back()->with(
                'success',
                'Terima kasih! Ulasan Anda berhasil dikirim.'
            );
        });
    }
}
