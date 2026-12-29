<?php

namespace App\Http\Controllers;


use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminPemesananController extends Controller
{
    private function cekAdmin()
    {
        abort_unless(Auth::user()?->role === 'admin', 403);
    }

    // DAFTAR PEMESANAN
    public function index(Request $request)
    {
        $this->cekAdmin();

        $query = Pemesanan::with(['details', 'pembayaran']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pemesanans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPemesanan = Pemesanan::count();

        $menungguKonfirmasi = Pemesanan::where(
            'status', 'menunggu_konfirmasi'
        )->count();

        $siapDiambil = Pemesanan::where(
            'status', 'dikonfirmasi'
        )->count();

        $sedangDisewa = Pemesanan::where(
            'status', 'sedang_disewa'
        )->count();

        $selesai = Pemesanan::where(
            'status', 'selesai'
        )->count();

        return view('admin.pemesanan.index', compact(
            'pemesanans',
            'totalPemesanan',
            'menungguKonfirmasi',
            'siapDiambil',
            'sedangDisewa',
            'selesai'
        ));
    }

    // DETAIL PEMESANAN
    public function show(Pemesanan $pemesanan)
    {
        $this->cekAdmin();

        $pemesanan->load(['details', 'pembayaran']);

        return view('admin.pemesanan.show', compact('pemesanan'));
    }

    // UPDATE STATUS PEMESANAN
    public function updateStatus(Request $request, Pemesanan $pemesanan)
    {
        $this->cekAdmin();

        $request->validate([
            'status' => 'required|in:dikonfirmasi,sedang_disewa,selesai,dibatalkan',
        ]);

        return DB::transaction(function () use ($request, $pemesanan) {

            $pemesanan = Pemesanan::whereKey($pemesanan->id)
                ->lockForUpdate()
                ->firstOrFail();

            $pembayaran = $pemesanan->pembayaran()
                ->lockForUpdate()
                ->first();

            $statusBaru = $request->status;

            $alurStatus = [
                'menunggu_konfirmasi' => [
                    'dikonfirmasi',
                    'dibatalkan'
                ],
                'dikonfirmasi' => [
                    'sedang_disewa',
                    'dibatalkan'
                ],
                'sedang_disewa' => [
                    'selesai'
                ],
                'selesai' => [],
                'dibatalkan' => [],
            ];

            if (!in_array(
                $statusBaru,
                $alurStatus[$pemesanan->status] ?? []
            )) {
                return back()->with(
                    'error',
                    'Perubahan status pemesanan tidak valid.'
                );
            }

            if (!$pembayaran) {
                return back()->with(
                    'error',
                    'Data pembayaran tidak ditemukan.'
                );
            }

            // TRANSFER BANK HARUS LUNAS SEBELUM KONFIRMASI
            if (
                $statusBaru === 'dikonfirmasi' &&
                $pembayaran->metode_pembayaran === 'transfer_bank' &&
                $pembayaran->status_pembayaran !== 'lunas'
            ) {
                return back()->with(
                    'error',
                    'Verifikasi pembayaran terlebih dahulu.'
                );
            }

            // BARANG HANYA BOLEH DISERAHKAN JIKA LUNAS
            if (
                 $statusBaru === 'sedang_disewa' &&
                $pembayaran->status_pembayaran !== 'lunas'
            ) {
                return back()->with(
                    'error',
                    'Pembayaran harus lunas sebelum barang diambil.'
                );
            }

            // PEMBATALAN PESANAN LUNAS MEMERLUKAN PROSES REFUND
            if (
                $statusBaru === 'dibatalkan' &&
                $pembayaran->status_pembayaran === 'lunas'
            ) {
                return back()->with(
                    'error',
                    'Pesanan lunas memerlukan proses pengembalian dana sebelum dibatalkan.'
                );
            }

            $pemesanan->status = $statusBaru;
            $pemesanan->save();

            $pesan = match ($statusBaru) {
                'dikonfirmasi' => 'Pesanan dikonfirmasi. Barang siap diambil pelanggan.',
                'sedang_disewa' => 'Barang telah diambil oleh pelanggan.',
                'selesai' => 'Penyewaan berhasil diselesaikan.',
                'dibatalkan' => 'Pemesanan berhasil dibatalkan.',
            };

            return back()->with('success', $pesan);
        });
    }
}

