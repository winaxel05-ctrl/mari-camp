<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminUlasanController extends Controller
{
    private function cekAdmin()
    {
        abort_unless(Auth::user()?->role === 'admin', 403);
    }

    // DAFTAR ULASAN PELANGGAN
    public function index(Request $request)
    {
        $this->cekAdmin();

        $query = Ulasan::with([
            'user',
            'produk',
            'pemesanan'
        ]);

        // PENCARIAN
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($user) use ($search) {
                    $user->where('name', 'like', '%' . $search . '%');
                })->orWhereHas('produk', function ($produk) use ($search) {
                    $produk->where('nama', 'like', '%' . $search . '%');
                });
            });
        }

        // FILTER RATING
        if (in_array($request->rating, ['1', '2', '3', '4', '5'], true)) {
            $query->where('rating', $request->rating);
        }

        // FILTER STATUS BALASAN
        if ($request->status === 'belum_dibalas') {
            $query->whereNull('balasan_admin');
        }

        if ($request->status === 'sudah_dibalas') {
            $query->whereNotNull('balasan_admin');
        }

        $ulasans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // STATISTIK ULASAN
        $totalUlasan = Ulasan::count();

        $rataRating = Ulasan::avg('rating') ?? 0;

        $belumDibalas = Ulasan::whereNull('balasan_admin')
            ->count();

        $sudahDibalas = Ulasan::whereNotNull('balasan_admin')
            ->count();

        return view('admin.ulasan.index', compact(
            'ulasans',
            'totalUlasan',
            'rataRating',
            'belumDibalas',
            'sudahDibalas'
        ));
    }

    // BALAS ULASAN PELANGGAN
    public function balas(Request $request, Ulasan $ulasan)
    {
        $this->cekAdmin();

        $request->validate([
            'balasan_admin' => 'required|string|max:1000',
        ]);

        $ulasan->update([
            'balasan_admin' => $request->balasan_admin,
        ]);

        return back()->with(
            'success',
            'Balasan ulasan berhasil disimpan.'
        );
    }
}
