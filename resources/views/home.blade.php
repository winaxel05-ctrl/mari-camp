
@extends('layouts.app')

@section('title', 'Mari Camp - Rental Outdoor Equipment')

@push('styles')
<style>
    .hero-camp {
        background: linear-gradient(120deg, #142e23, #2d6a4f);
        color: white;
        padding: 90px 0;
    }

    .hero-camp h1 {
        font-size: clamp(36px, 5vw, 60px);
        font-weight: 700;
        line-height: 1.2;
    }

    .section-label {
        color: #40916c;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
    }

    .product-card {
        background: white;
        border: 1px solid #e8e8e8;
        border-radius: 16px;
        overflow: hidden;
        transition: all .3s ease;
    }

    .product-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 15px 30px rgba(0,0,0,.08);
    }

    .product-image {
        width: 100%;
        height: 220px;
        object-fit: contain;
        background: #f8f8f5;
        padding: 15px;
    }

    .product-category {
        color: #40916c;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .product-name {
        font-size: 17px;
        font-weight: 700;
        min-height: 42px;
    }

    .product-price {
        color: #1b4332;
        font-size: 21px;
        font-weight: 700;
    }

    .product-rating {
        color: #f4b400;
        font-size: 14px;
    }

    .stock-info {
        font-size: 12px;
        color: #40916c;
    }

    .filter-btn {
        border: 1px solid #d9e0da;
        background: white;
        color: #1b4332;
        border-radius: 30px;
        padding: 10px 20px;
        font-size: 13px;
        transition: .2s;
    }

    .filter-btn.active,
    .filter-btn:hover {
        background: #1b4332;
        color: white;
        border-color: #1b4332;
    }

    .btn-rent {
        background: #1b4332;
        color: white;
        border-radius: 9px;
        padding: 11px;
        font-size: 14px;
        font-weight: 500;
    }

    .btn-rent:hover {
        background: #40916c;
        color: white;
    }

    .search-product {
        border-radius: 30px;
        padding: 12px 20px;
    }

    .benefit-icon {
        width: 60px;
        height: 60px;
        background: #e8f3ec;
        color: #1b4332;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        margin: auto;
    }
</style>
@endpush

@section('content')

<!-- HERO SECTION -->
<section class="hero-camp">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-8">
                <span class="text-warning fw-semibold small">
                    YOUR NEXT ADVENTURE STARTS HERE
                </span>

                <h1 class="mt-3">
                    Jelajahi Alam,<br>
                    Ciptakan Cerita.
                </h1>

                <p class="mt-4 mb-4 text-white-50">
                    Sewa perlengkapan camping berkualitas
                    dengan harga terjangkau. Mari Camp siap
                    menemani setiap petualanganmu.
                </p>

                <a href="#peralatan"
                   class="btn btn-camp me-2">
                    Jelajahi Katalog
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

                @guest
                    <a href="{{ route('register') }}"
                       class="btn btn-outline-light py-2 px-4">
                        Gabung Member
                    </a>
                @endguest
            </div>

            <div class="col-lg-4 text-center mt-5 mt-lg-0">
                <i class="bi bi-tree-fill"
                   style="font-size: 180px; color: #95d5b2;">
                </i>
            </div>

        </div>
    </div>
</section>

<!-- KEUNGGULAN -->
<section class="bg-white py-4 border-bottom">
    <div class="container">
        <div class="row text-center g-4">

            <div class="col-6 col-md-3">
                <i class="bi bi-shield-check fs-2 text-success"></i>
                <h6 class="fw-bold mt-2">Kualitas Terjamin</h6>
                <small class="text-secondary">Bersih dan terawat</small>
            </div>

            <div class="col-6 col-md-3">
                <i class="bi bi-wallet2 fs-2 text-success"></i>
                <h6 class="fw-bold mt-2">Harga Terjangkau</h6>
                <small class="text-secondary">Sewa lebih hemat</small>
            </div>

            <div class="col-6 col-md-3">
                <i class="bi bi-calendar-check fs-2 text-success"></i>
                <h6 class="fw-bold mt-2">Booking Mudah</h6>
                <small class="text-secondary">Praktis dan cepat</small>
            </div>

            <div class="col-6 col-md-3">
                <i class="bi bi-headset fs-2 text-success"></i>
                <h6 class="fw-bold mt-2">Layanan Pelanggan</h6>
                <small class="text-secondary">Siap membantu</small>
            </div>

        </div>
    </div>
</section>



<!-- KATALOG PRODUK -->
<section class="py-5" id="peralatan">
    <div class="container py-3">

        <!-- NOTIFIKASI KERANJANG -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        <div class="text-center mb-4">
            <span class="section-label">
                EXPLORE OUR COLLECTION
            </span>

            <h2 class="fw-bold mt-2">
                Katalog Peralatan Camping
            </h2>

            <p class="text-secondary">
                Temukan perlengkapan terbaik untuk
                setiap petualanganmu.
            </p>
        </div>

        <!-- PENCARIAN -->
        <div class="row justify-content-center mb-4">
            <div class="col-md-6">
                <input type="text"
                       id="searchProduct"
                       class="form-control search-product"
                       placeholder="Cari peralatan camping...">
            </div>
        </div>

        <!-- FILTER KATEGORI -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">

            @foreach ([
                'Semua',
                'Tenda',
                'Carrier',
                'Sleeping Bag',
                'Alat Masak',
                'Jaket',
                'Sepatu',
                'Aksesoris'
            ] as $kategori)

                <button type="button"
                        class="filter-btn {{ $loop->first ? 'active' : '' }}"
                        data-filter="{{ $kategori }}">
                    {{ $kategori }}
                </button>

            @endforeach

        </div>

        <!-- DAFTAR PRODUK -->
        <div class="row g-4" id="productList">

            @foreach ($produks as $produk)

                <div class="col-sm-6 col-lg-3 product-item"
                     data-category="{{ $produk['kategori'] }}"
                     data-name="{{ strtolower($produk['nama']) }}">

                    <div class="product-card h-100 d-flex flex-column">

                        <img src="{{ asset('images/produk/' . $produk['gambar']) }}"
                             class="product-image"
                             alt="{{ $produk['nama'] }}"
                             loading="lazy"
                             onerror="this.onerror=null; this.src='https://placehold.co/400x300/f5f1e8/1b4332?text=Mari+Camp';">

                        <div class="p-3 d-flex flex-column flex-grow-1">

                            <div class="product-category mb-2">
                                {{ $produk['kategori'] }}
                            </div>

                            <h5 class="product-name">
                                {{ $produk['nama'] }}
                            </h5>

                            <!-- RATING -->
                            <div class="mb-3">
                                <span class="product-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-half"></i>
                                </span>

                                <small class="fw-semibold">
                                    {{ $produk['rating'] }}
                                </small>

                                <small class="text-secondary">
                                    ({{ $produk['ulasan'] }})
                                </small>
                            </div>

                            <!-- HARGA -->
                            <div class="mb-2">
                                <span class="product-price">
                                    Rp{{ number_format($produk['harga'], 0, ',', '.') }}
                                </span>

                                <small class="text-secondary">
                                    / hari
                                </small>
                            </div>

                            <!-- STOK -->
                            <div class="stock-info mb-3">
                                <i class="bi bi-check-circle-fill"></i>
                                Tersedia {{ $produk['stok'] }} unit
                            </div>

                            
{{-- TOMBOL PENYEWAAN --}}
@auth

    @if(Auth::user()->role === 'pelanggan')

        <div class="d-flex gap-2 mt-auto">

            {{-- SEWA SEKARANG --}}
            <form action="{{ route('keranjang.store', $produk['id']) }}"
                  method="POST"
                  class="flex-grow-1">

                @csrf

                <input type="hidden" name="langsung" value="1">

                <button type="submit"
                        class="btn btn-rent w-100"
                        style="background: #1b4332; border-radius: 8px;"
                        @disabled($produk['stok'] < 1)>

                    <i class="bi bi-bag me-1"></i>
                    Sewa Sekarang

                </button>

            </form>

            {{-- TAMBAH KERANJANG --}}
            <form action="{{ route('keranjang.store', $produk['id']) }}"
                  method="POST">

                @csrf

                <button type="submit"
                        class="btn btn-outline-success h-100 px-3"
                        style="border-radius: 8px;"
                        title="Tambah ke Keranjang"
                        aria-label="Tambah ke Keranjang"
                        @disabled($produk['stok'] < 1)>

                    <i class="bi bi-cart-plus"></i>

                </button>

            </form>

        </div>

    @else

        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-outline-success w-100 mt-auto">

            Kelola Produk

        </a>

    @endif

@else

    <a href="{{ route('login') }}"
       class="btn btn-rent w-100 mt-auto"
       style="background: #1b4332; border-radius: 8px;">

        <i class="bi bi-bag me-1"></i>
        Sewa Sekarang

    </a>

@endauth

                        </div>
                    </div>
                </div>

            @endforeach

        </div>

        <div id="emptyProduct"
             class="text-center py-5 d-none">

            <i class="bi bi-search fs-1 text-secondary"></i>

            <h5 class="mt-3">
                Produk tidak ditemukan
            </h5>

            <p class="text-secondary">
                Coba gunakan kata kunci atau kategori lainnya.
            </p>

        </div>

    </div>
</section>

<!-- MEMBERSHIP CRM -->
<section class="py-5" style="background: #1b4332;">
    <div class="container text-center text-white py-4">

        <i class="bi bi-gift fs-1 text-warning"></i>

        <h2 class="fw-bold mt-3">
            Gabung Mari Camp Membership
        </h2>

        <p class="text-white-50">
            Nantikan promo eksklusif, poin loyalitas,
            dan berbagai keuntungan khusus member.
        </p>

        @guest
            <a href="{{ route('register') }}"
               class="btn btn-warning px-4 py-2 mt-3 fw-semibold">
                Daftar Member Gratis
            </a>
        @endguest

    </div>
</section>

<!-- TENTANG KAMI -->
<section class="py-5 bg-white" id="tentang">
    <div class="container text-center py-4">

        <span class="section-label">
            GET TO KNOW US
        </span>

        <h2 class="fw-bold mt-2">
            Tentang Mari Camp
        </h2>

        <p class="text-secondary mx-auto mt-3"
           style="max-width: 750px;">
            Mari Camp merupakan layanan penyewaan
            peralatan camping yang mengutamakan kualitas,
            kenyamanan, dan kepuasan pelanggan.
            Kami hadir untuk membantu setiap petualanganmu
            menjadi lebih mudah dan menyenangkan.
        </p>

    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchProduct');
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productItems = document.querySelectorAll('.product-item');
    const emptyProduct = document.getElementById('emptyProduct');

    let activeCategory = 'semua';

    function filterProducts() {

        const keyword = searchInput
            ? searchInput.value.toLowerCase().trim()
            : '';

        let visibleCount = 0;

        productItems.forEach(function (item) {

            const name = (item.dataset.name || '')
                .toLowerCase();

            const category = (item.dataset.category || '')
                .toLowerCase().trim();

            const matchSearch = name.includes(keyword);

            const matchCategory =
                activeCategory === 'semua' ||
                category === activeCategory;

            const visible = matchSearch && matchCategory;

            item.classList.toggle('d-none', !visible);

            if (visible) {
                visibleCount++;
            }

        });

        if (emptyProduct) {
            emptyProduct.classList.toggle(
                'd-none',
                visibleCount !== 0
            );
        }
    }

    filterButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            filterButtons.forEach(function (btn) {
                btn.classList.remove('active');
            });

            this.classList.add('active');

            activeCategory = this.dataset.filter
                .toLowerCase().trim();

            filterProducts();

        });

    });

    if (searchInput) {
        searchInput.addEventListener('input', filterProducts);
    }

});
</script>
@endpush

