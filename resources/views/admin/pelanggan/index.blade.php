
@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('page-title', 'Data Pelanggan')

@section('content')

<style>
    .customer-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 25px;
        height: 100%;
    }

    .customer-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 22px;
    }

    .customer-avatar {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        background: #d8f3dc;
        color: #1b4332;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }

    .btn-mari {
        background: #1b4332;
        color: white;
    }

    .btn-mari:hover {
        background: #40916c;
        color: white;
    }

    .customer-table td {
        vertical-align: middle;
        font-size: 13px;
        padding-top: 18px;
        padding-bottom: 18px;
    }

    .customer-table th {
        font-size: 13px;
        white-space: nowrap;
    }

    .segment-badge {
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }
</style>

{{-- JUDUL HALAMAN --}}
<div class="mb-4">

    <h3 class="fw-bold">Data Pelanggan</h3>

    <p class="text-secondary">
        Kelola hubungan, aktivitas, dan segmentasi pelanggan Mari Camp.
    </p>

</div>

{{-- STATISTIK PELANGGAN --}}
<div class="row g-3 mb-4">

    {{-- TOTAL PELANGGAN --}}
    <div class="col-xl col-md-6">

        <div class="customer-card">

            <div class="customer-icon bg-success-subtle text-success mb-3">
                <i class="bi bi-people-fill"></i>
            </div>

            <small class="text-secondary">
                Total Pelanggan
            </small>

            <h3 class="fw-bold mt-2 mb-0">
                {{ $totalPelanggan }}
            </h3>

        </div>

    </div>

    {{-- PENDAFTARAN BARU --}}
    <div class="col-xl col-md-6">

        <div class="customer-card">

            <div class="customer-icon bg-primary-subtle text-primary mb-3">
                <i class="bi bi-person-plus-fill"></i>
            </div>

            <small class="text-secondary">
                Pendaftaran Baru
            </small>

            <h3 class="fw-bold mt-2 mb-1">
                {{ $pelangganBaru }}
            </h3>

            <small class="text-secondary">
                30 hari terakhir
            </small>

        </div>

    </div>

    {{-- CALON PELANGGAN --}}
    <div class="col-xl col-md-6">

        <div class="customer-card">

            <div class="customer-icon bg-secondary-subtle text-secondary mb-3">
                <i class="bi bi-person"></i>
            </div>

            <small class="text-secondary">
                Calon Pelanggan
            </small>

            <h3 class="fw-bold mt-2 mb-0">
                {{ $calonPelanggan }}
            </h3>

        </div>

    </div>

    {{-- SEGMEN PELANGGAN BARU --}}
<div class="col-xl col-md-6">

    <div class="customer-card">

        <div class="customer-icon bg-primary-subtle text-primary mb-3">
            <i class="bi bi-person-check"></i>
        </div>

        <small class="text-secondary">
            Pelanggan Baru
        </small>

        <h3 class="fw-bold mt-2 mb-0">
            {{ $segmenPelangganBaru }}
        </h3>

    </div>

</div>

    {{-- PELANGGAN AKTIF --}}
    <div class="col-xl col-md-6">

        <div class="customer-card">

            <div class="customer-icon bg-info-subtle text-info mb-3">
                <i class="bi bi-person-check-fill"></i>
            </div>

            <small class="text-secondary">
                Pelanggan Aktif
            </small>

            <h3 class="fw-bold mt-2 mb-0">
                {{ $pelangganAktif }}
            </h3>

        </div>

    </div>

    {{-- PELANGGAN LOYAL --}}
    <div class="col-xl col-md-6">

        <div class="customer-card">

            <div class="customer-icon bg-warning-subtle text-warning mb-3">
                <i class="bi bi-award-fill"></i>
            </div>

            <small class="text-secondary">
                Pelanggan Loyal
            </small>

            <h3 class="fw-bold mt-2 mb-0">
                {{ $pelangganLoyal }}
            </h3>

        </div>

    </div>

</div>

{{-- DAFTAR PELANGGAN --}}
<div class="customer-card mb-4">

    <div class="mb-4">

        <h5 class="fw-bold mb-1">
            <i class="bi bi-people text-success me-2"></i>
            Daftar Pelanggan
        </h5>

        <small class="text-secondary">
            Pantau aktivitas transaksi dan kategori pelanggan.
        </small>

    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <form action="{{ route('admin.pelanggan.index') }}"
          method="GET"
          class="mb-4">

        <div class="row g-3">

            <div class="col-lg-6">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama atau email pelanggan..."
                       value="{{ request('search') }}">

            </div>

            <div class="col-lg-4">

                <select name="segmentasi" class="form-select">

                    <option value="">
                        Semua Segmen
                    </option>

                    <option value="calon"
                        @selected(request('segmentasi') === 'calon')>
                        Calon Pelanggan
                    </option>

                    <option value="baru"
                        @selected(request('segmentasi') === 'baru')>
                        Pelanggan Baru
                    </option>

                    <option value="aktif"
                        @selected(request('segmentasi') === 'aktif')>
                        Pelanggan Aktif
                    </option>

                    <option value="loyal"
                        @selected(request('segmentasi') === 'loyal')>
                        Pelanggan Loyal
                    </option>

                </select>

            </div>

            <div class="col-lg-2">

                <div class="d-flex gap-2">

                    <button type="submit"
                            class="btn btn-mari flex-grow-1">

                        <i class="bi bi-search me-1"></i>
                        Cari

                    </button>

                    <a href="{{ route('admin.pelanggan.index') }}"
                       class="btn btn-outline-secondary"
                       title="Reset Filter">

                        <i class="bi bi-arrow-clockwise"></i>

                    </a>

                </div>

            </div>

        </div>

    </form>

    {{-- TABEL PELANGGAN --}}
    <div class="table-responsive">

        <table class="table customer-table align-middle">

            <thead class="table-light">

                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>Email</th>
                    <th>Bergabung</th>
                    <th>Transaksi Berhasil</th>
                    <th>Total Belanja</th>
                    <th>Segmentasi</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($pelanggans as $pelanggan)

                    @php
                        $warnaSegmen = match($pelanggan->segmentasi) {
                            'Loyal' => 'bg-warning-subtle text-warning-emphasis',
                            'Aktif' => 'bg-success-subtle text-success',
                            'Baru' => 'bg-primary-subtle text-primary',
                            default => 'bg-secondary-subtle text-secondary',
                        };

                        $namaSegmen = match($pelanggan->segmentasi) {
                            'Loyal' => 'Pelanggan Loyal',
                            'Aktif' => 'Pelanggan Aktif',
                            'Baru' => 'Pelanggan Baru',
                            default => 'Calon Pelanggan',
                        };
                    @endphp

                    <tr>

                        <td>
                            {{ $pelanggans->firstItem() + $loop->index }}
                        </td>

                        <td>

                            <div class="d-flex align-items-center gap-2">

                                <div class="customer-avatar">

                                    {{ strtoupper(substr($pelanggan->name, 0, 1)) }}

                                </div>

                                <span class="fw-semibold">
                                    {{ $pelanggan->name }}
                                </span>

                            </div>

                        </td>

                        <td>
                            {{ $pelanggan->email }}
                        </td>

                        <td>
                            {{ $pelanggan->created_at->format('d/m/Y') }}
                        </td>

                        <td>

                            <span class="fw-semibold">
                                {{ $pelanggan->total_transaksi }}
                            </span>

                            kali

                        </td>

                        <td class="fw-semibold text-success text-nowrap">

                            Rp{{ number_format($pelanggan->total_belanja ?? 0, 0, ',', '.') }}

                        </td>

                        <td>
                            <span class="segment-badge {{ $warnaSegmen }}">
                                @if($pelanggan->segmentasi === 'Loyal')
                                    <i class="bi bi-award-fill me-1"></i>
                                @endif
                                {{ $namaSegmen }}
                            </span>
                        </td>

                        {{-- TOMBOL DETAIL PELANGGAN --}}
                        <td>
                            <a href="{{ route('admin.pelanggan.show', $pelanggan->id) }}"
                               class="btn btn-sm btn-outline-success text-nowrap">
                                <i class="bi bi-eye me-1"></i>
                                Detail
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>

                        <td colspan="8" class="text-center py-5">

                            <i class="bi bi-people text-secondary"
                               style="font-size: 45px;"></i>

                            <h6 class="fw-bold mt-3">
                                Data Pelanggan Tidak Ditemukan
                            </h6>

                            <p class="text-secondary mb-0">
                                Coba gunakan kata kunci atau filter lainnya.
                            </p>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="mt-3">

        {{ $pelanggans->links('pagination::bootstrap-5') }}

    </div>

</div>

{{-- INFORMASI SEGMENTASI --}}
<div class="customer-card">

    <h5 class="fw-bold mb-2">

        <i class="bi bi-diagram-3 text-success me-2"></i>
        Segmentasi Pelanggan

    </h5>

    <p class="text-secondary mb-4">
        Pengelompokan pelanggan berdasarkan jumlah transaksi
        yang telah dikonfirmasi dan dibayar lunas.
    </p>

    <div class="row g-3">

        <div class="col-lg-3 col-md-6">

            <div class="border rounded-4 p-3 h-100">

                <span class="segment-badge bg-secondary-subtle text-secondary">
                    Calon Pelanggan
                </span>

                <h5 class="fw-bold mt-3">0 Transaksi</h5>

                <small class="text-secondary">
                    Belum memiliki transaksi berhasil.
                </small>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="border rounded-4 p-3 h-100">

                <span class="segment-badge bg-primary-subtle text-primary">
                    Pelanggan Baru
                </span>

                <h5 class="fw-bold mt-3">1 Transaksi</h5>

                <small class="text-secondary">
                    Telah melakukan transaksi berhasil pertama.
                </small>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="border rounded-4 p-3 h-100">

                <span class="segment-badge bg-success-subtle text-success">
                    Pelanggan Aktif
                </span>

                <h5 class="fw-bold mt-3">2 - 4 Transaksi</h5>

                <small class="text-secondary">
                    Pelanggan yang melakukan penyewaan berulang.
                </small>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="border rounded-4 p-3 h-100">

                <span class="segment-badge bg-warning-subtle text-warning-emphasis">
                    Pelanggan Loyal
                </span>

                <h5 class="fw-bold mt-3">5+ Transaksi</h5>

                <small class="text-secondary">
                    Pelanggan dengan frekuensi penyewaan tinggi.
                </small>

            </div>

        </div>

    </div>

</div>

@endsection
