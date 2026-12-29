<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AdminLaporanController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
        ]);

        // FILTER PERIODE
        $tanggalAwal = $request->input(
            'tanggal_awal',
            now()->startOfMonth()->toDateString()
        ) ?: now()->startOfMonth()->toDateString();

        $tanggalAkhir = $request->input(
            'tanggal_akhir',
            now()->toDateString()
        ) ?: now()->toDateString();

        $awal = Carbon::parse($tanggalAwal)->startOfDay();
        $akhir = Carbon::parse($tanggalAkhir)->endOfDay();

        // DATA TRANSAKSI
        $query = Pemesanan::whereBetween(
            'created_at',
            [$awal, $akhir]
        );

        $totalTransaksi = (clone $query)->count();

        $transaksiSelesai = (clone $query)
            ->where('status', 'selesai')
            ->count();

        $transaksiDibatalkan = (clone $query)
            ->where('status', 'dibatalkan')
            ->count();

        // TRANSAKSI SELESAI DAN LUNAS
        $transaksiBerhasil = (clone $query)
            ->where('status', 'selesai')
            ->whereHas('pembayaran', function ($q) {
                $q->where('status_pembayaran', 'lunas');
            });

        $totalPendapatan = (clone $transaksiBerhasil)
            ->sum('total_harga');

        $idPemesanan = (clone $transaksiBerhasil)
            ->pluck('id');

        // TOTAL PRODUK DISEWA
        $totalProdukDisewa = DetailPemesanan::whereIn(
            'pemesanan_id',
            $idPemesanan
        )->sum('jumlah');

        // PRODUK PALING BANYAK DISEWA
        $produkTerlaris = DetailPemesanan::whereIn(
            'pemesanan_id',
            $idPemesanan
        )
            ->selectRaw('produk_id, nama_produk, SUM(jumlah) as total_disewa')
            ->groupBy('produk_id', 'nama_produk')
            ->orderByDesc('total_disewa')
            ->limit(5)
            ->get();

        // GRAFIK PENDAPATAN 6 BULAN TERAKHIR
        $labelBulan = [];
        $dataPendapatan = [];

        for ($i = 5; $i >= 0; $i--) {

            $bulan = now()->startOfMonth()->subMonths($i);

            $labelBulan[] = $bulan
                ->locale('id')
                ->translatedFormat('M Y');

            $dataPendapatan[] = (float) Pemesanan::where(
                'status',
                'selesai'
            )
                ->whereHas('pembayaran', function ($q) {
                    $q->where('status_pembayaran', 'lunas');
                })
                ->whereBetween('created_at', [
                    $bulan->copy()->startOfMonth(),
                    $bulan->copy()->endOfMonth()
                ])
                ->sum('total_harga');
        }

        // RIWAYAT TRANSAKSI
        $pemesanans = (clone $query)
            ->with(['user', 'pembayaran', 'details'])
            ->latest()
            ->get();

        return view('admin.laporan.index', compact(
            'tanggalAwal',
            'tanggalAkhir',
            'totalTransaksi',
            'transaksiSelesai',
            'transaksiDibatalkan',
            'totalPendapatan',
            'totalProdukDisewa',
            'produkTerlaris',
            'labelBulan',
            'dataPendapatan',
            'pemesanans'
        ));
    }
}
