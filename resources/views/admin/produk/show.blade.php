
@extends('layouts.admin')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-1">Detail Produk</h3>

        <p class="text-secondary mb-0">
            Informasi lengkap peralatan camping Mari Camp.
        </p>

    </div>

    <a href="{{ route('admin.produk.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-1"></i>
        Kembali

    </a>

</div>

<div class="card border-0 rounded-4 p-4">

    <div class="row g-4 align-items-center">

        <div class="col-lg-5">

            <div class="rounded-4 p-4"
                 style="background: #f5f5f5;">

                <img src="{{ asset('images/produk/' . $produk->gambar) }}"
                     alt="{{ $produk->nama }}"
                     class="img-fluid"
                     style="width: 100%;
                            height: 300px;
                            object-fit: contain;">

            </div>

        </div>

        <div class="col-lg-7">

            <span class="badge bg-success-subtle text-success mb-3">
                {{ $produk->kategori }}
            </span>

            <h2 class="fw-bold">
                {{ $produk->nama }}
            </h2>

            <div class="mb-3">

                <i class="bi bi-star-fill text-warning"></i>

                <strong>{{ $produk->rating }}</strong>

                <span class="text-secondary">
                    ({{ $produk->ulasan }} ulasan)
                </span>

            </div>

            <h3 class="fw-bold" style="color: #1b4332;">

                Rp{{ number_format($produk->harga, 0, ',', '.') }}

                <small class="text-secondary fs-6 fw-normal">
                    / hari
                </small>

            </h3>

            <hr>

            <div class="row g-3 mb-4">

                <div class="col-md-6">

                    <div class="bg-light rounded-3 p-3">

                        <small class="text-secondary">
                            Total Stok
                        </small>

                        <h5 class="fw-bold mt-2 mb-0">
                            {{ $produk->stok }} Unit
                        </h5>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="bg-light rounded-3 p-3">

                        <small class="text-secondary">
                            Status Produk
                        </small>

                        <div class="mt-2">

                            @if($produk->stok > 0)

                                <span class="badge text-bg-success">
                                    Tersedia
                                </span>

                            @else

                                <span class="badge text-bg-danger">
                                    Stok Habis
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

            <a href="{{ route('admin.produk.edit', $produk->id) }}"
               class="btn text-white w-100 py-2"
               style="background: #1b4332;">

                <i class="bi bi-pencil-square me-2"></i>
                Edit Produk

            </a>

        </div>

    </div>

</div>

@endsection
