
@extends('layouts.admin')

@section('title', 'Data Produk')
@section('page-title', 'Data Produk')

@push('styles')
<style>

    .produk-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        height: 100%;
        border: 1px solid #eeeeee;
    }

    .produk-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .foto-produk {
        width: 65px;
        height: 65px;
        object-fit: contain;
        background: #f5f5f5;
        border-radius: 10px;
        padding: 5px;
    }

    .table th {
        font-size: 12px;
        color: #6c757d;
        white-space: nowrap;
        padding: 14px;
    }

    .table td {
        vertical-align: middle;
        padding: 14px;
        font-size: 13px;
    }

    .btn-primary-camp {
        background: #1b4332;
        color: white;
        border: none;
    }

    .btn-primary-camp:hover {
        background: #2d6a4f;
        color: white;
    }

    .pagination {
        margin-bottom: 0;
    }

    .page-link {
        color: #1b4332;
    }

    .page-item.active .page-link {
        background: #1b4332;
        border-color: #1b4332;
    }

</style>
@endpush

@section('content')
@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show"
         role="alert">

        <i class="bi bi-check-circle-fill me-2"></i>

        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>

    </div>

@endif

@if(session('error'))

    <div class="alert alert-danger alert-dismissible fade show"
         role="alert">

        <i class="bi bi-exclamation-circle-fill me-2"></i>

        {{ session('error') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>

    </div>

@endif
{{-- JUDUL HALAMAN --}}
<div class="d-flex flex-wrap justify-content-between
            align-items-center gap-3 mb-4">

    <div>
        <h3 class="fw-bold mb-1">Data Produk</h3>

        <p class="text-secondary mb-0">
            Kelola seluruh peralatan camping Mari Camp.
        </p>
    </div>

    <a href="{{ route('admin.produk.create') }}"
       class="btn btn-primary-camp px-4 py-2">

        <i class="bi bi-plus-lg me-2"></i>
        Tambah Produk

    </a>

</div>

{{-- STATISTIK PRODUK --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">

        <div class="produk-card">

            <div class="produk-icon bg-success-subtle text-success">
                <i class="bi bi-box-seam"></i>
            </div>

            <p class="text-secondary mb-2">
                Total Produk
            </p>

            <h3 class="fw-bold">{{ $totalProduk }}</h3>

            <small class="text-secondary">
                Seluruh peralatan camping
            </small>

        </div>

    </div>

    <div class="col-md-4">

        <div class="produk-card">

            <div class="produk-icon bg-primary-subtle text-primary">
                <i class="bi bi-grid"></i>
            </div>

            <p class="text-secondary mb-2">
                Total Kategori
            </p>

            <h3 class="fw-bold">{{ $totalKategori }}</h3>

            <small class="text-secondary">
                Kategori peralatan tersedia
            </small>

        </div>

    </div>

    <div class="col-md-4">

        <div class="produk-card">

            <div class="produk-icon bg-danger-subtle text-danger">
                <i class="bi bi-exclamation-circle"></i>
            </div>

            <p class="text-secondary mb-2">
                Stok Habis
            </p>

            <h3 class="fw-bold">{{ $stokHabis }}</h3>

            <small class="text-secondary">
                Produk dengan stok 0
            </small>

        </div>

    </div>

</div>

{{-- TABEL PRODUK --}}
<div class="produk-card">

    <h5 class="fw-bold mb-4">
        Daftar Peralatan Camping
    </h5>

    {{-- PENCARIAN DAN FILTER --}}
    <form method="GET"
          action="{{ route('admin.produk.index') }}"
          class="row g-3 mb-4">

        <div class="col-md-6">

            <div class="input-group">

                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama produk..."
                       value="{{ request('search') }}">

            </div>

        </div>

        <div class="col-md-3">

            <select name="kategori" class="form-select">

                <option value="">Semua Kategori</option>

                @foreach($kategoris as $kategori)

                    <option value="{{ $kategori }}"
                        @selected(request('kategori') == $kategori)>

                        {{ $kategori }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="col-md-3 d-flex gap-2">

            <button type="submit"
                    class="btn btn-primary-camp flex-grow-1">

                <i class="bi bi-funnel me-1"></i>
                Filter

            </button>

            <a href="{{ route('admin.produk.index') }}"
               class="btn btn-outline-secondary">

                Reset

            </a>

        </div>

    </form>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga / Hari</th>
                    <th>Stok</th>
                    <th>Rating</th>
                    <th class="text-center">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($produks as $produk)

                    <tr>

                        <td>
                            {{ $produks->firstItem() + $loop->index }}
                        </td>

                        <td>

                            <div class="d-flex align-items-center gap-3">

                                <img src="{{ asset('images/produk/' . $produk->gambar) }}"
                                     class="foto-produk"
                                     alt="{{ $produk->nama }}">

                                <span class="fw-semibold">
                                    {{ $produk->nama }}
                                </span>

                            </div>

                        </td>

                        <td>

                            <span class="badge bg-success-subtle text-success">

                                {{ $produk->kategori }}

                            </span>

                        </td>

                        <td class="fw-semibold text-success">

                            Rp{{ number_format($produk->harga, 0, ',', '.') }}

                        </td>

                        <td>

                            @if($produk->stok > 0)

                                <span class="text-success">
                                    {{ $produk->stok }} unit
                                </span>

                            @else

                                <span class="badge text-bg-danger">
                                    Habis
                                </span>

                            @endif

                        </td>

                        <td>

                            <i class="bi bi-star-fill text-warning"></i>

                            {{ $produk->rating }}

                            <small class="text-secondary">
                                ({{ $produk->ulasan }})
                            </small>

                        </td>

                        <td>

                            <div class="d-flex justify-content-center gap-2">

                                {{-- DETAIL --}}
                                <a href="{{ route('admin.produk.show', $produk->id) }}"
                                   class="btn btn-sm btn-outline-success"
                                   title="Detail">

                                    <i class="bi bi-eye"></i>

                                </a>

                                {{-- EDIT --}}
                                <a href="{{ route('admin.produk.edit', $produk->id) }}"
                                   class="btn btn-sm btn-outline-warning"
                                   title="Edit">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                {{-- HAPUS --}}
                                <form action="{{ route('admin.produk.destroy', $produk->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center py-5">

                            <i class="bi bi-inbox text-secondary"
                               style="font-size: 50px;"></i>

                            <h6 class="fw-bold mt-3">
                                Produk Tidak Ditemukan
                            </h6>

                            <p class="text-secondary">
                                Belum ada produk yang sesuai.
                            </p>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="mt-4">

        {{ $produks->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection
