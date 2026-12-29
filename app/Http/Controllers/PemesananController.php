<?php

namespace App\Http\Controllers;


use App\Models\Keranjang;
use App\Models\Produk;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PemesananController extends Controller
{
    // HALAMAN CHECKOUT
    public function checkout()
    {
        abort_unless(Auth::user()->role === 'pelanggan', 403);

        $keranjangs = Keranjang::with('produk')
            ->where('user_id', Auth::id())
            ->get();

        if ($keranjangs->isEmpty()) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $subtotal = $keranjangs->sum(function ($item) {
            return $item->produk->harga * $item->jumlah;
        });

        return view('pelanggan.checkout', compact(
            'keranjangs',
            'subtotal'
        ));
    }

    // MENYIMPAN PEMESANAN
    public function store(Request $request)
    {
        abort_unless(Auth::user()->role === 'pelanggan', 403);

        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:1000',
            'tanggal_pengambilan' => 'required|date|after_or_equal:today',
            'tanggal_pengembalian' => 'required|date|after:tanggal_pengambilan',
            'catatan' => 'nullable|string|max:1000',
            'metode_pembayaran' => 'required|in:transfer_bank,bayar_di_tempat',
            'bukti_pembayaran' => 'required_if:metode_pembayaran,transfer_bank|nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $pengambilan = Carbon::parse(
            $request->tanggal_pengambilan
        );

        $pengembalian = Carbon::parse(
            $request->tanggal_pengembalian
        );

        $durasi = (int) $pengambilan->diffInDays($pengembalian);

        $bukti = null;

        try {

            DB::transaction(function () use (
                $request,
                $pengambilan,
                $pengembalian,
                $durasi,
                &$bukti
            ) {

                $keranjangs = Keranjang::where('user_id', Auth::id())
                    ->orderBy('produk_id')
                    ->lockForUpdate()
                    ->get();

                if ($keranjangs->isEmpty()) {
                    throw ValidationException::withMessages([
                        'keranjang' => 'Keranjang masih kosong.'
                    ]);
                }

                $subtotal = 0;

                foreach ($keranjangs as $item) {

                    $produk = Produk::lockForUpdate()
                        ->findOrFail($item->produk_id);

                    $jumlahDipesan = DetailPemesanan::where(
                        'produk_id', $produk->id
                    )
                    ->whereHas('pemesanan', function ($query) use (
                        $pengambilan,
                        $pengembalian
                    ) {
                        $query->whereIn('status', [
                            'menunggu_konfirmasi',
                            'dikonfirmasi',
                            'sedang_disewa'
                        ])
                        ->whereDate('tanggal_pengambilan', '<', $pengembalian)
                        ->whereDate('tanggal_pengembalian', '>', $pengambilan);
                    })
                    ->sum('jumlah');

                    $stokTersedia = $produk->stok - $jumlahDipesan;

                    if ($item->jumlah > $stokTersedia) {
                        throw ValidationException::withMessages([
                            'stok' => 'Stok ' . $produk->nama .
                                ' tidak mencukupi pada tanggal tersebut.'
                        ]);
                    }

                    $item->setRelation('produk', $produk);

                    $subtotal += $produk->harga * $item->jumlah;
                }

                $total = $subtotal * $durasi;

                $pemesanan = Pemesanan::create([
                    'user_id' => Auth::id(),
                    'kode_pemesanan' => 'MC-' . strtoupper(Str::random(12)),
                    'nama_pelanggan' => $request->nama_pelanggan,
                    'no_hp' => $request->no_hp,
                    'alamat' => $request->alamat,
                    'tanggal_pengambilan' => $request->tanggal_pengambilan,
                    'tanggal_pengembalian' => $request->tanggal_pengembalian,
                    'durasi' => $durasi,
                    'subtotal' => $subtotal,
                    'total_harga' => $total,
                    'catatan' => $request->catatan,
                    'status' => 'menunggu_konfirmasi',
                ]);

                foreach ($keranjangs as $item) {

                    DetailPemesanan::create([
                        'pemesanan_id' => $pemesanan->id,
                        'produk_id' => $item->produk_id,
                        'nama_produk' => $item->produk->nama,
                        'jumlah' => $item->jumlah,
                        'harga' => $item->produk->harga,
                        'subtotal' => $item->produk->harga
                            * $item->jumlah * $durasi,
                    ]);
                }

                if (
                    $request->metode_pembayaran === 'transfer_bank'
                    && $request->hasFile('bukti_pembayaran')
                ) {
                    $bukti = $request->file('bukti_pembayaran')
                        ->store('bukti-pembayaran', 'local');

                    if (!$bukti) {
                        throw new \RuntimeException(
                            'Bukti pembayaran gagal disimpan.'
                        );
                    }
                }

                Pembayaran::create([
                    'pemesanan_id' => $pemesanan->id,
                    'metode_pembayaran' => $request->metode_pembayaran,
                    'jumlah_bayar' => $total,
                    'bukti_pembayaran' => $bukti,
                    'status_pembayaran' =>
                        $request->metode_pembayaran === 'transfer_bank'
                            ? 'menunggu_verifikasi'
                            : 'belum_dibayar',
                ]);

                Keranjang::whereIn(
                    'id', $keranjangs->pluck('id')
                )->delete();

            });

        } catch (\Throwable $e) {

            if ($bukti) {
                Storage::disk('local')->delete($bukti);
            }

            throw $e;
        }

        return redirect()->route('pelanggan.dashboard')
            ->with('success', 'Pemesanan berhasil dibuat!');
    }
}

