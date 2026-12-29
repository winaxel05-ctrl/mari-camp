<?php

namespace App\Http\Controllers;


use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    // MENAMPILKAN KERANJANG
    public function index()
    {
        abort_unless(Auth::user()->role === 'pelanggan', 403);

        $keranjangs = Keranjang::with('produk')
            ->where('user_id', Auth::id())
            ->get();

        $total = $keranjangs->sum(function ($item) {
            return $item->produk->harga * $item->jumlah;
        });

        return view('pelanggan.keranjang', compact(
            'keranjangs',
            'total'
        ));
    }

    // MENAMBAHKAN PRODUK
    public function store(Request $request, $id)
    {
        abort_unless(Auth::user()->role === 'pelanggan', 403);

        $produk = Produk::findOrFail($id);

        $keranjang = Keranjang::where('user_id', Auth::id())
            ->where('produk_id', $produk->id)
            ->first();

        $jumlah = ($keranjang?->jumlah ?? 0) + 1;

        if ($jumlah > $produk->stok) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        Keranjang::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'produk_id' => $produk->id,
            ],
            [
                'jumlah' => $jumlah,
            ]
        );

       
if ($request->boolean('langsung')) {
    return redirect()->route('keranjang.index')
        ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
}

return redirect()->to(route('home') . '#peralatan')
    ->with('success', 'Produk berhasil ditambahkan ke keranjang.');

    }

    // MENGUBAH JUMLAH PRODUK
    public function update(Request $request, $id)
    {
        abort_unless(Auth::user()->role === 'pelanggan', 403);

        $keranjang = Keranjang::with('produk')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $request->validate([
            'jumlah' => 'required|integer|min:1|max:' .
                $keranjang->produk->stok,
        ]);

        $keranjang->update([
            'jumlah' => $request->jumlah,
        ]);

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    // MENGHAPUS PRODUK
    public function destroy($id)
    {
        abort_unless(Auth::user()->role === 'pelanggan', 403);

        $keranjang = Keranjang::where('user_id', Auth::id())
            ->findOrFail($id);

        $keranjang->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }
}

