
@extends('layouts.admin')

@section('title', 'Rating & Ulasan')
@section('page-title', 'Rating & Ulasan')

@section('content')

<style>
    .review-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        height: 100%;
    }

    .review-stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .review-green {
        background: #d8eee3;
        color: #198754;
    }

    .review-yellow {
        background: #fff3cd;
        color: #e5a800;
    }

    .review-blue {
        background: #dbeafe;
        color: #0d6efd;
    }

    .review-cyan {
        background: #cff4fc;
        color: #0891b2;
    }

    .review-avatar {
        width: 45px;
        height: 45px;
        background: #d8f3dc;
        color: #1b4332;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        flex-shrink: 0;
    }

    .review-stars {
        color: #ffc107;
        font-size: 17px;
    }

    .review-comment {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 16px;
        overflow-wrap: anywhere;
    }

    .review-reply {
        background: #eef7f0;
        border-left: 3px solid #40916c;
        border-radius: 8px;
        padding: 15px;
        overflow-wrap: anywhere;
    }

    .review-btn {
        background: #1b4332;
        color: #fff;
        border: none;
    }

    .review-btn:hover {
        background: #40916c;
        color: #fff;
    }

    .review-item {
        border: 1px solid #e8e8e8;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 18px;
    }
</style>

{{-- JUDUL HALAMAN --}}
<div class="mb-4">
    <h2 class="fw-bold">Rating & Ulasan</h2>
    <p class="text-secondary">
        Kelola kepuasan dan hubungan pelanggan Mari Camp.
    </p>
</div>

{{-- VALIDASI --}}
@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

{{-- STATISTIK --}}
<div class="row g-3 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="review-card">
            <div class="review-stat-icon review-green">
                <i class="bi bi-chat-square-text-fill"></i>
            </div>

            <p class="text-secondary mb-2">Total Ulasan</p>
            <h3 class="fw-bold mb-0">{{ $totalUlasan }}</h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="review-card">
            <div class="review-stat-icon review-yellow">
                <i class="bi bi-star-fill"></i>
            </div>

            <p class="text-secondary mb-2">Rata-rata Rating</p>

            <h3 class="fw-bold mb-0">
                {{ number_format($rataRating, 1) }}
                <small class="fs-6 text-secondary">/ 5</small>
            </h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="review-card">
            <div class="review-stat-icon review-blue">
                <i class="bi bi-chat-dots-fill"></i>
            </div>

            <p class="text-secondary mb-2">Belum Dibalas</p>
            <h3 class="fw-bold mb-0">{{ $belumDibalas }}</h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="review-card">
            <div class="review-stat-icon review-cyan">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <p class="text-secondary mb-2">Sudah Dibalas</p>
            <h3 class="fw-bold mb-0">{{ $sudahDibalas }}</h3>
        </div>
    </div>

</div>

{{-- DAFTAR ULASAN --}}
<div class="review-card">

    <h5 class="fw-bold mb-1">
        <i class="bi bi-star text-success me-2"></i>
        Daftar Ulasan Pelanggan
    </h5>

    <p class="text-secondary small mb-4">
        Pantau pengalaman dan tanggapi masukan pelanggan.
    </p>

    {{-- PENCARIAN DAN FILTER --}}
    <form action="{{ route('admin.ulasan.index') }}"
          method="GET"
          class="row g-2 mb-4">

        <div class="col-lg-5">
            <input type="text"
                   name="search"
                   class="form-control"
                   value="{{ request('search') }}"
                   placeholder="Cari pelanggan atau produk...">
        </div>

        <div class="col-lg-3">
            <select name="rating" class="form-select">

                <option value="">Semua Rating</option>

                @for($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}"
                        @selected(request('rating') == $i)>
                        {{ $i }} Bintang
                    </option>
                @endfor

            </select>
        </div>

        <div class="col-lg-2">
            <select name="status" class="form-select">

                <option value="">Semua Status</option>

                <option value="belum_dibalas"
                    @selected(request('status') === 'belum_dibalas')>
                    Belum Dibalas
                </option>

                <option value="sudah_dibalas"
                    @selected(request('status') === 'sudah_dibalas')>
                    Sudah Dibalas
                </option>

            </select>
        </div>

        <div class="col-lg-2 d-flex gap-2">

            <button class="btn review-btn flex-grow-1">
                <i class="bi bi-search me-1"></i>
                Cari
            </button>

            <a href="{{ route('admin.ulasan.index') }}"
               class="btn btn-outline-secondary"
               title="Reset filter">
                <i class="bi bi-arrow-clockwise"></i>
            </a>

        </div>

    </form>

    {{-- DATA ULASAN --}}
    @forelse($ulasans as $ulasan)

        <div class="review-item">

            <div class="d-flex justify-content-between
                        align-items-start flex-wrap gap-3 mb-3">

                <div class="d-flex align-items-center gap-3">

                    <div class="review-avatar">
                        {{ strtoupper(substr($ulasan->user?->name ?? 'P', 0, 1)) }}
                    </div>

                    <div>
                        <h6 class="fw-bold mb-1">
                            {{ $ulasan->user?->name ?? 'Pelanggan' }}
                        </h6>

                        <div class="text-secondary small">
                            {{ $ulasan->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>

                </div>

                <div class="text-end">

                    <div class="review-stars">

                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= $ulasan->rating
                                ? 'bi-star-fill'
                                : 'bi-star' }}"></i>
                        @endfor

                        <span class="text-dark fw-bold ms-1">
                            {{ $ulasan->rating }}.0
                        </span>

                    </div>

                    @if($ulasan->balasan_admin)
                        <span class="badge bg-success-subtle text-success">
                            Sudah Dibalas
                        </span>
                    @else
                        <span class="badge bg-warning-subtle text-warning-emphasis">
                            Belum Dibalas
                        </span>
                    @endif

                </div>

            </div>

            {{-- INFORMASI PRODUK --}}
            <div class="mb-3">

                <span class="text-success fw-semibold">
                    <i class="bi bi-box-seam me-1"></i>
                    {{ $ulasan->produk?->nama ?? 'Produk' }}
                </span>

                <span class="text-secondary small ms-2">
                    Pesanan #{{ $ulasan->pemesanan_id }}
                </span>

            </div>

            {{-- KOMENTAR PELANGGAN --}}
            <div class="review-comment mb-3">
                {{ $ulasan->komentar }}
            </div>

            {{-- BALASAN ADMIN --}}
            @if($ulasan->balasan_admin)

                <div class="review-reply mb-3">

                    <div class="fw-bold text-success small mb-2">
                        <i class="bi bi-reply-fill me-1"></i>
                        Balasan Mari Camp
                    </div>

                    {{ $ulasan->balasan_admin }}

                </div>

            @endif

            {{-- FORM BALASAN --}}
            <form action="{{ route('admin.ulasan.balas', $ulasan->id) }}"
                  method="POST">

                @csrf
                @method('PATCH')

                <label class="form-label small fw-semibold">
                    {{ $ulasan->balasan_admin
                        ? 'Edit Balasan'
                        : 'Balas Ulasan Pelanggan' }}
                </label>

                <textarea name="balasan_admin"
                          class="form-control mb-3"
                          rows="3"
                          maxlength="1000"
                          placeholder="Tulis balasan yang ramah dan profesional..."
                          required>{{ $ulasan->balasan_admin }}</textarea>

                <div class="text-end">

                    <button type="submit" class="btn review-btn">

                        <i class="bi bi-send me-1"></i>

                        {{ $ulasan->balasan_admin
                            ? 'Simpan Perubahan'
                            : 'Kirim Balasan' }}

                    </button>

                </div>

            </form>

        </div>

    @empty

        <div class="text-center py-5">

            <i class="bi bi-chat-square-text
                      text-secondary display-5"></i>

            <h6 class="fw-bold mt-3">
                Belum Ada Ulasan
            </h6>

            <p class="text-secondary small">
                Tidak ada ulasan pelanggan yang ditemukan.
            </p>

        </div>

    @endforelse

    <div class="mt-4">
        {{ $ulasans->links() }}
    </div>

</div>

@endsection
