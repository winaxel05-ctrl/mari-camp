<?php

namespace App\Http\Controllers;



use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminPembayaranController extends Controller
{
    private function cekAdmin()
    {
        abort_unless(Auth::user()?->role === 'admin', 403);
    }

    // DAFTAR PEMBAYARAN
    public function index(Request $request)
    {
        $this->cekAdmin();

        $query = Pembayaran::with('pemesanan');

        if ($request->filled('status')) {
            $query->where(
                'status_pembayaran',
                $request->status
            );
        }

        $pembayarans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPembayaran = Pembayaran::count();

        $menungguVerifikasi = Pembayaran::where(
            'status_pembayaran', 'menunggu_verifikasi'
        )->count();

        $lunas = Pembayaran::where(
            'status_pembayaran', 'lunas'
        )->count();

        $totalPendapatan = Pembayaran::where(
            'status_pembayaran', 'lunas'
        )->sum('jumlah_bayar');

        return view('admin.pembayaran.index', compact(
            'pembayarans',
            'totalPembayaran',
            'menungguVerifikasi',
            'lunas',
            'totalPendapatan'
        ));
    }

    // DETAIL PEMBAYARAN
    public function show(Pembayaran $pembayaran)
    {
        $this->cekAdmin();

        $pembayaran->load('pemesanan.details');

        return view('admin.pembayaran.show', compact(
            'pembayaran'
        ));
    }

    

// MENAMPILKAN BUKTI TRANSFER
public function bukti(Pembayaran $pembayaran)
{
    $this->cekAdmin();

    $path = $pembayaran->bukti_pembayaran;

    $disk = Storage::disk('local');

    abort_unless(
        $path && $disk->exists($path),
        404,
        'Bukti pembayaran tidak ditemukan.'
    );

    $file = $disk->get($path);

    $info = @getimagesizefromstring($file);

    abort_unless(
        $info && in_array($info['mime'], [
            'image/png',
            'image/jpeg'
        ]),
        415,
        'Format gambar tidak valid.'
    );

    $gambar = base64_encode($file);

    return response(
        '<!DOCTYPE html>
        <html>
        <head>
            <title>Bukti Pembayaran | Mari Camp</title>
        </head>
        <body style="
            background:#1B4332;
            text-align:center;
            padding:30px;
            font-family:Arial;
            color:white;
        ">
            <h2>Bukti Pembayaran</h2>

            <img src="data:' . $info['mime'] . ';base64,' . $gambar . '"
                style="
                    max-width:100%;
                    max-height:80vh;
                    border-radius:12px;
                    background:white;
                ">
        </body>
        </html>',
        200,
        [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
        ]
    );
}


    // VERIFIKASI PEMBAYARAN
    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        $this->cekAdmin();

        $request->validate([
            'status_pembayaran' => 'required|in:lunas,ditolak',
            'catatan_admin' => 'required_if:status_pembayaran,ditolak|nullable|string|max:1000',
        ]);

        return DB::transaction(function () use (
            $request,
            $pembayaran
        ) {

            $pemesanan = Pemesanan::whereKey(
                $pembayaran->pemesanan_id
            )->lockForUpdate()->firstOrFail();

            $pembayaran = Pembayaran::whereKey(
                $pembayaran->id
            )->lockForUpdate()->firstOrFail();

            if ($pemesanan->status === 'dibatalkan') {
                return back()->with(
                    'error',
                    'Pemesanan sudah dibatalkan.'
                );
            }

            if ($pembayaran->status_pembayaran === 'lunas') {
                return back()->with(
                    'error',
                    'Pembayaran sudah lunas.'
                );
            }

            if ($pembayaran->metode_pembayaran === 'transfer_bank') {

                if (
                    $pembayaran->status_pembayaran !==
                    'menunggu_verifikasi'
                ) {
                    return back()->with(
                        'error',
                        'Status pembayaran tidak dapat diverifikasi.'
                    );
                }

                if (
                    $request->status_pembayaran === 'lunas' &&
                    (
                        !$pembayaran->bukti_pembayaran ||
                        !Storage::disk('local')->exists(
                            $pembayaran->bukti_pembayaran
                        )
                    )
                ) {
                    return back()->with(
                        'error',
                        'Bukti transfer tidak ditemukan.'
                    );
                }

            } elseif (
                $pembayaran->metode_pembayaran === 'bayar_di_tempat'
            ) {

                if (
                    $pemesanan->status !== 'dikonfirmasi' ||
                    $pembayaran->status_pembayaran !== 'belum_dibayar' ||
                    $request->status_pembayaran !== 'lunas'
                ) {
                    return back()->with(
                        'error',
                        'Pembayaran tunai belum dapat diproses.'
                    );
                }

            } else {
                return back()->with(
                    'error',
                    'Metode pembayaran tidak valid.'
                );
            }

            $pembayaran->update([
                'status_pembayaran' => $request->status_pembayaran,
                'diverifikasi_oleh' => Auth::id(),
                'tanggal_verifikasi' => now(),
                'tanggal_pembayaran' =>
                    $request->status_pembayaran === 'lunas'
                        ? now()
                        : null,
                'catatan_admin' => $request->catatan_admin,
            ]);

            return back()->with(
                'success',
                $request->status_pembayaran === 'lunas'
                    ? 'Pembayaran berhasil diverifikasi.'
                    : 'Pembayaran telah ditolak.'
            );

        });
    }
}
