
@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('page-title', 'Dashboard Admin')

@push('styles')

<style>

    .admin-welcome {
        background: linear-gradient(120deg, #1b4332, #40916c);
        color: white;
        padding: 30px;
        border-radius: 18px;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 22px;
        height: 100%;
        border: 1px solid #eeeeee;
        transition: 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .content-card {
        background: white;
        border-radius: 18px;
        padding: 25px;
        border: 1px solid #eeeeee;
    }

    .table th {
        color: #6c757d;
        font-size: 12px;
        white-space: nowrap;
    }

    .table td {
        font-size: 12px;
        vertical-align: middle;
        padding: 16px 10px;
    }

</style>

@endpush

@section('content')

{{-- WELCOME BANNER --}}
<div class="admin-welcome mb-4">

    <div class="row align-items-center">

        <div class="col-md-9">

            <small style="letter-spacing: 2px; color: #b7e4c7;">
                MARI CAMP MANAGEMENT SYSTEM
            </small>

            <h3 class="fw-bold mt-3">
                Selamat Datang, {{ Auth::user()->name }}!
            </h3>

            <p class="mb-0">
                Kelola penyewaan, transaksi, dan hubungan
                pelanggan dalam satu dashboard.
            </p>

        </div>

        <div class="col-md-3 text-center d-none d-md-block">

            <i class="bi bi-tree-fill"
               style="font-size: 90px; opacity: 0.25;">
            </i>

        </div>

    </div>

</div>

{{-- STATISTIK UTAMA --}}
@php

    $statistik = [

        [
            'judul' => 'Total Produk',
            'nilai' => $totalProduk,
            'icon' => 'bi-box-seam',
            'warna' => 'success',
            'deskripsi' => 'Peralatan camping'
        ],

        [
            'judul' => 'Total Pelanggan',
            'nilai' => $totalPelanggan,
            'icon' => 'bi-people',
            'warna' => 'primary',
            'deskripsi' => 'Pelanggan terdaftar'
        ],

        [
            'judul' => 'Total Pemesanan',
            'nilai' => $totalPemesanan,
            'icon' => 'bi-bag-check',
            'warna' => 'success',
            'deskripsi' => 'Seluruh transaksi'
        ],

        [
            'judul' => 'Total Pembayaran Lunas',
            'nilai' => 'Rp' . number_format(
                $totalPendapatan, 0, ',', '.'
            ),
            'icon' => 'bi-wallet2',
            'warna' => 'success',
            'deskripsi' => 'Pembayaran terverifikasi'
        ],

        [
            'judul' => 'Menunggu Konfirmasi',
            'nilai' => $menungguKonfirmasi,
            'icon' => 'bi-clock-history',
            'warna' => 'warning',
            'deskripsi' => 'Pesanan perlu diproses'
        ],

        [
            'judul' => 'Menunggu Verifikasi',
            'nilai' => $menungguVerifikasi,
            'icon' => 'bi-credit-card',
            'warna' => 'warning',
            'deskripsi' => 'Pembayaran perlu diperiksa'
        ],

        [
            'judul' => 'Sedang Disewa',
            'nilai' => $sedangDisewa,
            'icon' => 'bi-box-arrow-up-right',
            'warna' => 'primary',
            'deskripsi' => 'Penyewaan aktif'
        ],

        [
            'judul' => 'Pesanan Selesai',
            'nilai' => $pesananSelesai,
            'icon' => 'bi-check-circle',
            'warna' => 'success',
            'deskripsi' => 'Penyewaan telah selesai'
        ],

    ];

@endphp

<div class="row g-3 mb-4">

    @foreach($statistik as $stat)

        <div class="col-xl-3 col-md-6">

            <div class="stat-card">

                <div class="stat-icon
                            bg-{{ $stat['warna'] }}-subtle
                            text-{{ $stat['warna'] }}">

                    <i class="bi {{ $stat['icon'] }}"></i>

                </div>

                <p class="text-secondary mb-2">
                    {{ $stat['judul'] }}
                </p>

                <h4 class="fw-bold text-break">
                    {{ $stat['nilai'] }}
                </h4>

                <small class="text-secondary">
                    {{ $stat['deskripsi'] }}
                </small>

            </div>

        </div>

    @endforeach

</div>

{{-- PEMESANAN TERBARU --}}
<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h5 class="fw-bold mb-1">
                Pemesanan Terbaru
            </h5>

            <small class="text-secondary">
                Daftar transaksi terbaru dari pelanggan Mari Camp.
            </small>

        </div>

        <i class="bi bi-receipt fs-3 text-success"></i>

    </div>

    @if($pemesananTerbaru->isEmpty())

        <div class="text-center py-5">

            <i class="bi bi-inbox text-secondary"
               style="font-size: 60px;"></i>

            <h5 class="fw-bold mt-3">
                Belum Ada Pemesanan
            </h5>

            <p class="text-secondary">
                Pesanan pelanggan akan muncul di sini.
            </p>

        </div>

    @else

        <div class="table-responsive">

            <table class="table align-middle">

                <thead class="table-light">

                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Peralatan</th>
                        <th>Tanggal Sewa</th>
                        <th>Total Harga</th>
                        <th>Metode Bayar</th>
                        <th>Status Bayar</th>
                        <th>Status Pesanan</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($pemesananTerbaru as $pesanan)

                        @php

                            $statusBayar = $pesanan->pembayaran
                                ?->status_pembayaran;

                            $warnaBayar = match($statusBayar) {
                                'lunas' => 'success',
                                'menunggu_verifikasi' => 'warning',
                                'ditolak' => 'danger',
                                default => 'secondary',
                            };

                            $warnaPesanan = match($pesanan->status) {
                                'menunggu_konfirmasi' => 'warning',
                                'dikonfirmasi' => 'info',
                                'sedang_disewa' => 'primary',
                                'selesai' => 'success',
                                'dibatalkan' => 'danger',
                                default => 'secondary',
                            };

                        @endphp

                        <tr>

                            <td>

                                <strong class="text-success">
                                    {{ $pesanan->kode_pemesanan }}
                                </strong>

                                <br>

                                <small class="text-secondary">
                                    {{ $pesanan->created_at->format('d/m/Y') }}
                                </small>

                            </td>

                            <td>

                                <strong>
                                    {{ $pesanan->nama_pelanggan }}
                                </strong>

                                <br>

                                <small class="text-secondary">
                                    {{ $pesanan->no_hp }}
                                </small>

                            </td>

                            <td>

                                @foreach($pesanan->details as $detail)

                                    <div class="mb-1">

                                        {{ $detail->nama_produk }}

                                        <span class="text-secondary">
                                            x{{ $detail->jumlah }}
                                        </span>

                                    </div>

                                @endforeach

                            </td>

                            <td>

                                {{ \Carbon\Carbon::parse($pesanan->tanggal_pengambilan)->format('d/m/Y') }}

                                <br>

                                {{ \Carbon\Carbon::parse($pesanan->tanggal_pengembalian)->format('d/m/Y') }}

                                <br>

                                <small class="text-secondary">
                                    {{ $pesanan->durasi }} hari
                                </small>

                            </td>

                            <td class="fw-bold text-success">

                                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}

                            </td>

                            <td>

                                {{ ucwords(str_replace(
                                    '_',
                                    ' ',
                                    $pesanan->pembayaran?->metode_pembayaran ?? '-'
                                )) }}

                            </td>

                            <td>

                                <span class="badge text-bg-{{ $warnaBayar }}">

                                    {{ ucwords(str_replace(
                                        '_',
                                        ' ',
                                        $statusBayar ?? 'belum_dibayar'
                                    )) }}

                                </span>

                            </td>

                            <td>

                                <span class="badge text-bg-{{ $warnaPesanan }}">

                                    {{ ucwords(str_replace(
                                        '_',
                                        ' ',
                                        $pesanan->status
                                    )) }}

                                </span>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @endif

</div>

@endsection
