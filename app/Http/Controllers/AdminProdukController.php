<?php

namespace App\Http\Controllers;



use App\Models\Produk;
use App\Models\Keranjang;
use App\Models\DetailPemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;

class AdminProdukController extends Controller
{
    private function cekAdmin()
    {
        abort_unless(Auth::user()?->role === 'admin', 403);
    }

    private function kategori()
    {
        return [
            'Tenda',
            'Carrier',
            'Sleeping Bag',
            'Alat Masak',
            'Aksesoris',
            'Jaket',
            'Sepatu',
        ];
    }

    // MENAMPILKAN DATA PRODUK
    public function index(Request $request)
    {
        $this->cekAdmin();

        $query = Produk::query();

        if ($request->filled('search')) {
            $query->where(
                'nama', 'like', '%' . $request->search . '%'
            );
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $produks = $query->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalProduk = Produk::count();

        $totalKategori = Produk::distinct()
            ->count('kategori');

        $stokHabis = Produk::where('stok', 0)->count();

        $kategoris = $this->kategori();

        return view('admin.produk.index', compact(
            'produks',
            'totalProduk',
            'totalKategori',
            'stokHabis',
            'kategoris'
        ));
    }

    // FORM TAMBAH PRODUK
    public function create()
    {
        $this->cekAdmin();

        $kategoris = $this->kategori();

        return view('admin.produk.create', compact('kategoris'));
    }

    // SIMPAN PRODUK BARU
    public function store(Request $request)
    {
        $this->cekAdmin();

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:' . implode(',', $this->kategori()),
            'harga' => 'required|integer|min:1',
            'stok' => 'required|integer|min:0',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $gambar = $request->file('gambar');

        $namaGambar = Str::uuid() . '.' . $gambar->extension();

        $gambar->move(
            public_path('images/produk'),
            $namaGambar
        );

        $data['gambar'] = $namaGambar;
        $data['rating'] = 0;
        $data['ulasan'] = 0;

        try {
            Produk::create($data);
        } catch (\Throwable $e) {
            @unlink(public_path('images/produk/' . $namaGambar));
            throw $e;
        }

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // DETAIL PRODUK
    public function show(Produk $produk)
    {
        $this->cekAdmin();

        return view('admin.produk.show', compact('produk'));
    }

    // FORM EDIT PRODUK
    public function edit(Produk $produk)
    {
        $this->cekAdmin();

        $kategoris = $this->kategori();

        return view('admin.produk.edit', compact(
            'produk',
            'kategoris'
        ));
    }

    // UPDATE PRODUK
    public function update(Request $request, Produk $produk)
    {
        $this->cekAdmin();

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:' . implode(',', $this->kategori()),
            'harga' => 'required|integer|min:1',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        unset($data['gambar']);

        $namaGambar = null;

        if ($request->hasFile('gambar')) {

            $gambar = $request->file('gambar');

            $namaGambar = Str::uuid() . '.' . $gambar->extension();

            $gambar->move(
                public_path('images/produk'),
                $namaGambar
            );

            $data['gambar'] = $namaGambar;
        }

        try {
            $produk->update($data);
        } catch (\Throwable $e) {
            if ($namaGambar) {
                @unlink(public_path('images/produk/' . $namaGambar));
            }

            throw $e;
        }

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // HAPUS PRODUK
    public function destroy(Produk $produk)
    {
        $this->cekAdmin();

        $pernahDipesan = DetailPemesanan::where(
            'produk_id', $produk->id
        )->exists();

        $adaDiKeranjang = Keranjang::where(
            'produk_id', $produk->id
        )->exists();

        if ($pernahDipesan || $adaDiKeranjang) {
            return back()->with(
                'error',
                'Produk tidak dapat dihapus karena memiliki riwayat pemesanan atau masih berada di keranjang pelanggan.'
            );
        }

        try {
            $produk->delete();
        } catch (QueryException $e) {
            return back()->with(
                'error',
                'Produk tidak dapat dihapus karena masih terhubung dengan data lain.'
            );
        }

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}

