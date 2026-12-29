
@extends('layouts.app')

@section('title', 'Keranjang Saya')

@section('content')

<section style="background: #f3f0e7; min-height: 80vh;"
         class="py-5">

    <div class="container">

        <h2 class="fw-bold mb-2">Keranjang Saya</h2>
        <p class="text-secondary mb-4">
            Persiapkan perlengkapan untuk petualanganmu.
        </p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="row g-4">

            <div class="col-lg-8">

                @forelse($keranjangs as $item)

                <div class="card border-0 rounded-4 mb-3">
                    <div class="card-body">

                        <div class="row align-items-center g-3">

                            <div class="col-md-3">
                                <img src="{{ asset('images/produk/' . $item->produk->gambar) }}"
                                     class="img-fluid rounded"
                                     style="height: 120px; width: 100%; object-fit: contain;">
                            </div>

                            <div class="col-md-5">

                                <small class="text-success">
                                    {{ $item->produk->kategori }}
                                </small>

                                <h6 class="fw-bold mt-1">
                                    {{ $item->produk->nama }}
                                </h6>

                                <p class="text-success fw-bold">
                                    Rp{{ number_format($item->produk->harga, 0, ',', '.') }}
                                    <small class="text-secondary">/ hari</small>
                                </p>

                                <form action="{{ route('keranjang.update', $item->id) }}"
                                      method="POST"
                                      class="d-flex gap-2">

                                    @csrf
                                    @method('PATCH')

                                    <input type="number"
                                           name="jumlah"
                                           value="{{ $item->jumlah }}"
                                           min="1"
                                           max="{{ $item->produk->stok }}"
                                           class="form-control form-control-sm"
                                           style="width: 75px;"
                                           required>

                                    <button class="btn btn-sm btn-outline-success">
                                        Update
                                    </button>

                                </form>

                            </div>

                            <div class="col-md-4 text-md-end">

                                <h6 class="fw-bold">
                                    Rp{{ number_format($item->produk->harga * $item->jumlah, 0, ',', '.') }}
                                </h6>

                                <form action="{{ route('keranjang.destroy', $item->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Hapus produk ini?')">

                                        <i class="bi bi-trash"></i>
                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>
                </div>

                @empty

                <div class="card border-0 rounded-4 p-5 text-center">

                    <i class="bi bi-cart-x text-secondary"
                       style="font-size: 60px;"></i>

                    <h5 class="fw-bold mt-3">
                        Keranjang masih kosong
                    </h5>

                    <p class="text-secondary">
                        Yuk, pilih perlengkapan camping favoritmu.
                    </p>

                    <a href="{{ route('home') }}#peralatan"
                       class="btn btn-success">
                        Jelajahi Katalog
                    </a>

                </div>

                @endforelse

            </div>

            <div class="col-lg-4">

                <div class="card border-0 rounded-4 p-4">

                    <h5 class="fw-bold mb-4">
                        Ringkasan Keranjang
                    </h5>

                    <div class="d-flex justify-content-between">

                        <span>Total Barang</span>
                        <strong>{{ $keranjangs->sum('jumlah') }} unit</strong>

                    </div>

                    <hr>

                    <small class="text-secondary">
                        Subtotal per hari
                    </small>

                    <h3 class="fw-bold mt-2"
                        style="color: #1b4332;">

                        Rp{{ number_format($total, 0, ',', '.') }}

                    </h3>

                    <p class="small text-secondary">
                        Total akhir dihitung berdasarkan durasi penyewaan.
                    </p>

                    
@if($keranjangs->isNotEmpty())

    <a href="{{ route('checkout.index') }}"
       class="btn text-white w-100 py-2"
       style="background: #1b4332;">

        Lanjut Pemesanan
        <i class="bi bi-arrow-right"></i>

    </a>

@else

    <button class="btn btn-secondary w-100 py-2"
            disabled>

        Lanjut Pemesanan

    </button>

@endif

                    <a href="{{ route('home') }}#peralatan"
                       class="btn btn-outline-success w-100 mt-2">

                        Lanjut Belanja

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
