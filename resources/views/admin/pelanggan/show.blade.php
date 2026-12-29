
@extends('layouts.admin')

@section('title', 'Detail Pelanggan')
@section('page-title', 'Detail Pelanggan')

@section('content')

<style>
    .profile-card {
        background: white;
        border-radius: 18px;
        padding: 25px;
        height: 100%;
    }

    .profile-avatar {
        width: 85px;
        height: 85px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #d8f3dc;
        color: #1b4332;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 35px;
        font-weight: 700;
    }

    .profile-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }

    .history-table th {
        font-size: 13px;
        white-space: nowrap;
    }

    .history-table td {
        font-size: 13px;
        vertical-align: middle;
        padding-top: 18px;
        padding-bottom: 18px;
    }

    .btn-mari {
        background: #1b4332;
        color: white;
    }

    .btn-mari:hover {
        background: #40916c;
        color: white;
    }
</style>

{{-- JUDUL HALAMAN --}}
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold">Detail Pelanggan</h3>

        <p class="text-secondary mb-0">
            Informasi profil dan aktivitas pelanggan Mari Camp.
        </p>

    </div>

    <a href="{{ route('admin.pelanggan.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-1"></i>
        Kembali

    </a>

</div>

{{-- PROFIL PELANGGAN --}}
<div class="profile-card mb-4">

    <div class="row align-items-center g-4">

        <div class="col-lg-8">

            <div class="d-flex align-items-center gap-4">

                <div class="profile-avatar">
                    {{ strtoupper(substr($pelanggan->name, 0, 1)) }}
                </div>

                <div>

                    <h3 class="fw-bold mb-1">
                        {{ $pelanggan->name }}
                    </h3>

                    <p class="text-secondary mb-2">
                        <i class="bi bi-envelope me-1"></i>
                        {{ $pelanggan->email }}
                    </p>

                    @php
                        $warnaSegmen = match($segmentasi) {
                            'Pelanggan Loyal' => 'warning',
                            'Pelanggan Aktif' => 'success',
                            'Pelanggan Baru' => 'primary',
                            default => 'secondary',
                        };
                    @endphp

                    <span class="badge rounded-pill bg-{{ $warnaSegmen }}-subtle text-{{ $warnaSegmen }}-emphasis px-3 py-2">

                        <i class="bi bi-person-check me-1"></i>
                        {{ $segmentasi }}

                    </span>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="bg-light rounded-4 p-3">

                <small class="text-secondary">
                    Tanggal Bergabung
                </small>

                <h6 class="fw-bold mt-2">

                    <i class="bi bi-calendar-event me-1 text-success"></i>

                    {{ $pelanggan->created_at->format('d/m/Y') }}

                </h6>

                <small class="text-secondary">
                    ID Pelanggan: #{{ $pelanggan->id }}
                </small>

            </div>

        </div>

    </div>

</div>

{{-- STATISTIK PELANGGAN --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">

        <div class="profile-card">

            <div class="profile-icon bg-success-subtle text-success mb-3">
                <i class="bi bi-bag-check-fill"></i>
            </div>

            <small class="text-secondary">
                Transaksi Berhasil
            </small>

            <h3 class="fw-bold mt-2 mb-0">
                {{ $totalTransaksi }}
            </h3>

        </div>

    </div>

    <div class="col-md-4">

        <div class="profile-card">

            <div class="profile-icon bg-warning-subtle text-warning mb-3">
                <i class="bi bi-wallet2"></i>
            </div>

            <small class="text-secondary">
                Total Belanja
            </small>

            <h3 class="fw-bold text-success mt-2 mb-0">

                Rp{{ number_format($totalBelanja, 0, ',', '.') }}

            </h3>

        </div>

    </div>

    <div class="col-md-4">

        <div class="profile-card">

            <div class="profile-icon bg-primary-subtle text-primary mb-3">
                <i class="bi bi-box-seam"></i>
            </div>

            <small class="text-secondary">
                Penyewaan Aktif
            </small>

            <h3 class="fw-bold mt-2 mb-0">
                {{ $penyewaanAktif }}
            </h3>

        </div>

    </div>

</div>

{{-- RIWAYAT TRANSAKSI --}}
<div class="profile-card">

    <div class="mb-4">

        <h5 class="fw-bold mb-1">

            <i class="bi bi-clock-history text-success me-2"></i>
            Riwayat Transaksi

        </h5>

        <small class="text-secondary">
            Seluruh aktivitas pemesanan pelanggan.
        </small>

    </div>

    <div class="table-responsive">

        <table class="table history-table align-middle">

            <thead class="table-light">

                <tr>
                    <th>Kode Pesanan</th>
                    <th>Peralatan</th>
                    <th>Tanggal Sewa</th>
                    <th>Total Harga</th>
                    <th>Pembayaran</th>
                    <th>Status Pesanan</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($pemesanans as $pesanan)

                    @php
                        $statusBayar = $pesanan->pembayaran?->status_pembayaran;

                        $warnaBayar = match($statusBayar) {
                            'lunas' => 'success',
                            'menunggu_verifikasi' => 'warning',
                            'ditolak' => 'danger',
                            default => 'secondary',
                        };

                        $warnaPesanan = match($pesanan->status) {
                            'menunggu_konfirmasi' => 'warning',
                            'dikonfirmasi' => 'success',
                            'sedang_disewa' => 'primary',
                            'selesai' => 'success',
                            'dibatalkan' => 'danger',
                            default => 'secondary',
                        };
                    @endphp

                    <tr>

                        <td>

                            <span class="fw-semibold text-success">

                                {{ $pesanan->kode_pemesanan }}

                            </span>

                            <div class="text-secondary mt-1">

                                {{ $pesanan->created_at->format('d/m/Y') }}

                            </div>

                        </td>

                        <td>

                            @foreach($pesanan->details as $detail)

                                <div class="mb-1">

                                    {{ $detail->nama_produk }}

                                    <small class="text-secondary">
                                        x{{ $detail->jumlah }}
                                    </small>

                                </div>

                            @endforeach

                        </td>

                        <td class="text-nowrap">

                            {{ $pesanan->tanggal_pengambilan->format('d/m/Y') }}

                            <br>

                            {{ $pesanan->tanggal_pengembalian->format('d/m/Y') }}

                            <div class="text-secondary mt-1">
                                {{ $pesanan->durasi }} hari
                            </div>

                        </td>

                        <td class="fw-semibold text-success text-nowrap">

                            Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}

                        </td>

                        <td>

                            <span class="badge text-bg-{{ $warnaBayar }}">

                                {{ ucwords(str_replace('_', ' ', $statusBayar ?? 'belum_dibayar')) }}

                            </span>

                        </td>

                        <td>

                            <span class="badge text-bg-{{ $warnaPesanan }}">

                                {{ $pesanan->status === 'dikonfirmasi'
                                    ? 'Siap Diambil'
                                    : ucwords(str_replace('_', ' ', $pesanan->status)) }}

                            </span>

                        </td>

                        <td>

                            <a href="{{ route('admin.pemesanan.show', $pesanan->id) }}"
                               class="btn btn-sm btn-outline-success"
                               title="Lihat Detail Pemesanan">

                                <i class="bi bi-eye"></i>

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center py-5">

                            <i class="bi bi-inbox text-secondary"
                               style="font-size: 45px;"></i>

                            <h6 class="fw-bold mt-3">
                                Belum Ada Transaksi
                            </h6>

                            <p class="text-secondary mb-0">
                                Pelanggan ini belum melakukan pemesanan.
                            </p>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">

        {{ $pemesanans->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection
