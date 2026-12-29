<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPelangganController extends Controller
{
    // DAFTAR PELANGGAN
    public function index(Request $request)
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        // KRITERIA TRANSAKSI BERHASIL
        $transaksiBerhasil = function ($q) {
            $q->whereIn('status', [
                'dikonfirmasi',
                'sedang_disewa',
                'selesai'
            ])->whereHas('pembayaran', function ($bayar) {
                $bayar->where('status_pembayaran', 'lunas');
            });
        };

        // DATA PELANGGAN DAN TRANSAKSI
        $query = User::where('role', 'pelanggan')
            ->withCount([
                'pemesanans as total_transaksi' => $transaksiBerhasil
            ])
            ->withSum([
                'pemesanans as total_belanja' => $transaksiBerhasil
            ], 'total_harga');

        // PENCARIAN PELANGGAN
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // FILTER SEGMENTASI
        switch ($request->segmentasi) {

            case 'calon':
                $query->whereHas(
                    'pemesanans',
                    $transaksiBerhasil,
                    '=',
                    0
                );
                break;

            case 'baru':
                $query->whereHas(
                    'pemesanans',
                    $transaksiBerhasil,
                    '=',
                    1
                );
                break;

            case 'aktif':
                $query->whereHas(
                    'pemesanans',
                    $transaksiBerhasil,
                    '>=',
                    2
                )->whereHas(
                    'pemesanans',
                    $transaksiBerhasil,
                    '<=',
                    4
                );
                break;

            case 'loyal':
                $query->whereHas(
                    'pemesanans',
                    $transaksiBerhasil,
                    '>=',
                    5
                );
                break;
        }

        $pelanggans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // SEGMENTASI OTOMATIS
        $pelanggans->getCollection()->transform(function ($pelanggan) {

            $jumlah = (int) $pelanggan->total_transaksi;

            $pelanggan->segmentasi = match (true) {
                $jumlah >= 5 => 'Loyal',
                $jumlah >= 2 => 'Aktif',
                $jumlah === 1 => 'Baru',
                default => 'Calon Pelanggan',
            };

            return $pelanggan;
        });

        // TOTAL PELANGGAN
        $totalPelanggan = User::where('role', 'pelanggan')
            ->count();

        // PENDAFTARAN BARU 30 HARI
        $pelangganBaru = User::where('role', 'pelanggan')
            ->where('created_at', '>=', now()->subDays(30))
            ->count();

        // CALON PELANGGAN
        $calonPelanggan = User::where('role', 'pelanggan')
            ->whereHas(
                'pemesanans',
                $transaksiBerhasil,
                '=',
                0
            )->count();

        // PELANGGAN BARU BERDASARKAN TRANSAKSI
        $segmenPelangganBaru = User::where('role', 'pelanggan')
            ->whereHas(
                'pemesanans',
                $transaksiBerhasil,
                '=',
                1
            )->count();

        // PELANGGAN AKTIF
        $pelangganAktif = User::where('role', 'pelanggan')
            ->whereHas(
                'pemesanans',
                $transaksiBerhasil,
                '>=',
                2
            )->whereHas(
                'pemesanans',
                $transaksiBerhasil,
                '<=',
                4
            )->count();

        // PELANGGAN LOYAL
        $pelangganLoyal = User::where('role', 'pelanggan')
            ->whereHas(
                'pemesanans',
                $transaksiBerhasil,
                '>=',
                5
            )->count();

        return view('admin.pelanggan.index', compact(
            'pelanggans',
            'totalPelanggan',
            'pelangganBaru',
            'calonPelanggan',
            'segmenPelangganBaru',
            'pelangganAktif',
            'pelangganLoyal'
        ));
    }

    // DETAIL PELANGGAN
    public function show(User $pelanggan)
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        abort_unless($pelanggan->role === 'pelanggan', 404);

        // KRITERIA TRANSAKSI BERHASIL
        $transaksiBerhasil = function ($q) {
            $q->whereIn('status', [
                'dikonfirmasi',
                'sedang_disewa',
                'selesai'
            ])->whereHas('pembayaran', function ($bayar) {
                $bayar->where('status_pembayaran', 'lunas');
            });
        };

        // TOTAL TRANSAKSI BERHASIL
        $totalTransaksi = $pelanggan->pemesanans()
            ->where($transaksiBerhasil)
            ->count();

        // TOTAL BELANJA PELANGGAN
        $totalBelanja = $pelanggan->pemesanans()
            ->where($transaksiBerhasil)
            ->sum('total_harga');

        // PENYEWAAN AKTIF
        $penyewaanAktif = $pelanggan->pemesanans()
            ->where('status', 'sedang_disewa')
            ->count();

        // SEGMENTASI PELANGGAN
        $segmentasi = match (true) {
            $totalTransaksi >= 5 => 'Pelanggan Loyal',
            $totalTransaksi >= 2 => 'Pelanggan Aktif',
            $totalTransaksi === 1 => 'Pelanggan Baru',
            default => 'Calon Pelanggan',
        };

        // RIWAYAT SELURUH PEMESANAN
        $pemesanans = $pelanggan->pemesanans()
            ->with(['details', 'pembayaran'])
            ->latest()
            ->paginate(10);

        return view('admin.pelanggan.show', compact(
            'pelanggan',
            'totalTransaksi',
            'totalBelanja',
            'penyewaanAktif',
            'segmentasi',
            'pemesanans'
        ));
    }
}

