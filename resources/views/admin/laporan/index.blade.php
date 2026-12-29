
@extends('layouts.admin')

@section('title', 'Laporan Transaksi')
@section('page-title', 'Laporan Transaksi')

@section('content')

<style>
    .report-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        height: 100%;
    }

    .report-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .icon-green {
        background: #d8f3dc;
        color: #1b4332;
    }

    .icon-blue {
        background: #dbeafe;
        color: #2563eb;
    }

    .icon-yellow {
        background: #fff3cd;
        color: #b8860b;
    }

    .icon-cyan {
        background: #cff4fc;
        color: #0891b2;
    }

    .btn-report {
        background: #1b4332;
        color: #fff;
        border: none;
    }

    .btn-report:hover {
        background: #40916c;
        color: #fff;
    }

    .report-table th {
        background: #f5f7f5;
        color: #1b4332;
        font-size: 13px;
        white-space: nowrap;
        padding: 15px;
    }

    .report-table td {
        padding: 15px;
        vertical-align: middle;
        font-size: 13px;
    }

    .product-progress {
        height: 9px;
        background: #e8f0ea;
        border-radius: 20px;
        overflow: hidden;
    }

    .product-progress-bar {
        height: 100%;
        background: #40916c;
        border-radius: 20px;
    }

    .chart-container {
        position: relative;
        height: 300px;
    }

    #printHeader {
        display: none;
    }

    @media print {

        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        body {
            background: #fff !important;
        }

        body * {
            visibility: hidden;
        }

        #printArea,
        #printArea * {
            visibility: visible;
        }

        #printArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        #printHeader {
            display: block !important;
        }

        .no-print,
        .no-print * {
            display: none !important;
        }

        .report-card {
            box-shadow: none !important;
            border: 1px solid #ddd;
            break-inside: avoid;
        }

        .table-responsive {
            overflow: visible !important;
        }

        tr {
            break-inside: avoid;
        }

        * {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

{{-- JUDUL HALAMAN --}}
<div class="d-flex justify-content-between align-items-center
            flex-wrap gap-3 mb-4 no-print">

    <div>
        <h2 class="fw-bold mb-1">Laporan Transaksi</h2>

        <p class="text-secondary mb-0">
            Pantau performa penyewaan dan pendapatan Mari Camp.
        </p>
    </div>

    <button onclick="window.print()" class="btn btn-report px-4">
        <i class="bi bi-printer me-2"></i>
        Cetak Laporan
    </button>

</div>

{{-- VALIDASI --}}
@if($errors->any())
    <div class="alert alert-danger no-print">
        {{ $errors->first() }}
    </div>
@endif

{{-- FILTER PERIODE --}}
<div class="report-card mb-4 no-print">

    <h6 class="fw-bold mb-3">
        <i class="bi bi-calendar-range text-success me-2"></i>
        Filter Periode Laporan
    </h6>

    <form action="{{ route('admin.laporan.index') }}"
          method="GET"
          class="row g-3 align-items-end">

        <div class="col-md-4">

            <label class="form-label small fw-semibold">
                Tanggal Awal
            </label>

            <input type="date"
                   name="tanggal_awal"
                   class="form-control"
                   value="{{ $tanggalAwal }}"
                   required>

        </div>

        <div class="col-md-4">

            <label class="form-label small fw-semibold">
                Tanggal Akhir
            </label>

            <input type="date"
                   name="tanggal_akhir"
                   class="form-control"
                   value="{{ $tanggalAkhir }}"
                   required>

        </div>

        <div class="col-md-4 d-flex gap-2">

            <button type="submit"
                    class="btn btn-report flex-grow-1">

                <i class="bi bi-funnel me-1"></i>
                Terapkan Filter

            </button>

            <a href="{{ route('admin.laporan.index') }}"
               class="btn btn-outline-secondary">

                <i class="bi bi-arrow-clockwise me-1"></i>
                Reset

            </a>

        </div>

    </form>

</div>

<div id="printArea">

    {{-- KOP LAPORAN CETAK --}}
    <div id="printHeader" class="text-center mb-4">

        <h2 class="fw-bold" style="color: #1b4332;">
            MARI CAMP
        </h2>

        <p class="mb-1">
            Camping Equipment Rental
        </p>

        <hr>

        <h4 class="fw-bold">
            LAPORAN TRANSAKSI PENYEWAAN
        </h4>

        <p class="small">
            Dicetak pada {{ now()->format('d/m/Y H:i') }}
        </p>

    </div>

    {{-- INFORMASI PERIODE --}}
    <div class="mb-3">

        <span class="text-secondary small">
            <i class="bi bi-calendar3 me-1"></i>

            Periode:
            {{ \Carbon\Carbon::parse($tanggalAwal)->format('d/m/Y') }}
            -
            {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y') }}
        </span>

    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        {{-- TOTAL PENDAPATAN --}}
        <div class="col-md-6 col-xl-3">

            <div class="report-card">

                <div class="report-icon icon-green">
                    <i class="bi bi-wallet2"></i>
                </div>

                <p class="text-secondary mb-2">
                    Total Pendapatan
                </p>

                <h4 class="fw-bold mb-2">
                    Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                </h4>

                <small class="text-secondary">
                    Transaksi selesai dan lunas
                </small>

            </div>

        </div>

        {{-- TOTAL TRANSAKSI --}}
        <div class="col-md-6 col-xl-3">

            <div class="report-card">

                <div class="report-icon icon-blue">
                    <i class="bi bi-receipt"></i>
                </div>

                <p class="text-secondary mb-2">
                    Total Transaksi
                </p>

                <h4 class="fw-bold mb-2">
                    {{ $totalTransaksi }}
                </h4>

                <small class="text-secondary">
                    {{ $transaksiDibatalkan }} transaksi dibatalkan
                </small>

            </div>

        </div>

        {{-- TRANSAKSI SELESAI --}}
        <div class="col-md-6 col-xl-3">

            <div class="report-card">

                <div class="report-icon icon-cyan">
                    <i class="bi bi-check-circle-fill"></i>
                </div>

                <p class="text-secondary mb-2">
                    Transaksi Selesai
                </p>

                <h4 class="fw-bold mb-2">
                    {{ $transaksiSelesai }}
                </h4>

                <small class="text-secondary">
                    Penyewaan telah diselesaikan
                </small>

            </div>

        </div>

        {{-- PRODUK DISEWA --}}
        <div class="col-md-6 col-xl-3">

            <div class="report-card">

                <div class="report-icon icon-yellow">
                    <i class="bi bi-box-seam-fill"></i>
                </div>

                <p class="text-secondary mb-2">
                    Produk Disewa
                </p>

                <h4 class="fw-bold mb-2">
                    {{ $totalProdukDisewa }}
                    <small class="fs-6">Unit</small>
                </h4>

                <small class="text-secondary">
                    Dari transaksi selesai dan lunas
                </small>

            </div>

        </div>

    </div>

    {{-- GRAFIK DAN PRODUK TERLARIS --}}
    <div class="row g-3 mb-4">

        {{-- GRAFIK PENDAPATAN --}}
        <div class="col-lg-8">

            <div class="report-card">

                <h5 class="fw-bold mb-1">
                    Grafik Pendapatan
                </h5>

                <p class="text-secondary small mb-4">
                    Pendapatan penyewaan enam bulan terakhir.
                </p>

                <div class="chart-container">
                    <canvas id="pendapatanChart"></canvas>
                </div>

            </div>

        </div>

        {{-- PRODUK TERLARIS --}}
        <div class="col-lg-4">

            <div class="report-card">

                <h5 class="fw-bold mb-1">
                    Produk Terlaris
                </h5>

                <p class="text-secondary small mb-4">
                    Lima produk paling banyak disewa.
                </p>

                @php
                    $maksimalDisewa = max(
                        1,
                        $produkTerlaris->max('total_disewa') ?? 0
                    );
                @endphp

                @forelse($produkTerlaris as $produk)

                    <div class="mb-4">

                        <div class="d-flex justify-content-between
                                    align-items-center gap-2 mb-2">

                            <span class="small fw-semibold">
                                {{ $loop->iteration }}.
                                {{ $produk->nama_produk }}
                            </span>

                            <span class="small text-success fw-bold">
                                {{ $produk->total_disewa }} Unit
                            </span>

                        </div>

                        <div class="product-progress">

                            <div class="product-progress-bar"
                                 style="width: {{ ($produk->total_disewa / $maksimalDisewa) * 100 }}%">
                            </div>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-4">

                        <i class="bi bi-box-seam
                                  display-5 text-secondary"></i>

                        <p class="text-secondary small mt-3">
                            Belum ada produk yang selesai disewa.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

    {{-- TABEL RIWAYAT TRANSAKSI --}}
    <div class="report-card">

        <h5 class="fw-bold mb-1">
            Riwayat Transaksi
        </h5>

        <p class="text-secondary small mb-4">
            Daftar transaksi berdasarkan periode yang dipilih.
        </p>

        <div class="table-responsive">

            <table class="table table-hover report-table">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Transaksi</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($pemesanans as $pesanan)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold text-success">
                                {{ $pesanan->kode_pemesanan }}
                            </td>

                            <td>
                                {{ $pesanan->nama_pelanggan }}
                            </td>

                            <td>
                                {{ $pesanan->created_at->format('d/m/Y') }}
                            </td>

                            <td class="fw-semibold">
                                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </td>

                            {{-- STATUS PEMBAYARAN --}}
                            <td>

                                @php
                                    $statusBayar = $pesanan->pembayaran?->status_pembayaran
                                        ?? 'belum_dibayar';
                                @endphp

                                @if($statusBayar === 'lunas')

                                    <span class="badge bg-success-subtle text-success">
                                        Lunas
                                    </span>

                                @elseif($statusBayar === 'menunggu_verifikasi')

                                    <span class="badge bg-warning-subtle text-warning-emphasis">
                                        Menunggu Verifikasi
                                    </span>

                                @elseif($statusBayar === 'ditolak')

                                    <span class="badge bg-danger-subtle text-danger">
                                        Ditolak
                                    </span>

                                @else

                                    <span class="badge bg-secondary-subtle text-secondary">
                                        {{ ucwords(str_replace('_', ' ', $statusBayar)) }}
                                    </span>

                                @endif

                            </td>

                            {{-- STATUS PEMESANAN --}}
                            <td>

                                @if($pesanan->status === 'selesai')

                                    <span class="badge bg-success-subtle text-success">
                                        Selesai
                                    </span>

                                @elseif($pesanan->status === 'sedang_disewa')

                                    <span class="badge bg-primary-subtle text-primary">
                                        Sedang Disewa
                                    </span>

                                @elseif($pesanan->status === 'dikonfirmasi')

                                    <span class="badge bg-info-subtle text-info-emphasis">
                                        Siap Diambil
                                    </span>

                                @elseif($pesanan->status === 'dibatalkan')

                                    <span class="badge bg-danger-subtle text-danger">
                                        Dibatalkan
                                    </span>

                                @else

                                    <span class="badge bg-warning-subtle text-warning-emphasis">
                                        Menunggu Konfirmasi
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center py-5">

                                <i class="bi bi-receipt
                                          display-5 text-secondary"></i>

                                <h6 class="fw-bold mt-3">
                                    Belum Ada Transaksi
                                </h6>

                                <p class="text-secondary small mb-0">
                                    Tidak ada transaksi pada periode ini.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

                <tfoot>

                    <tr>

                        <td colspan="4" class="fw-bold text-end">
                            Total Pendapatan (Selesai & Lunas)
                        </td>

                        <td colspan="3" class="fw-bold text-success">
                            Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                        </td>

                    </tr>

                </tfoot>

            </table>

        </div>

    </div>

</div>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const canvas = document.getElementById('pendapatanChart');

        if (!canvas || typeof Chart === 'undefined') {
            return;
        }

        const rupiah = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        });

        const chart = new Chart(canvas, {

            type: 'bar',

            data: {

                labels: @json($labelBulan),

                datasets: [{

                    label: 'Pendapatan',

                    data: @json($dataPendapatan),

                    backgroundColor: '#40916C',

                    hoverBackgroundColor: '#1B4332',

                    borderRadius: 7,

                    maxBarThickness: 45

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    },

                    tooltip: {

                        callbacks: {

                            label: function(context) {
                                return 'Pendapatan: ' +
                                    rupiah.format(context.parsed.y);
                            }

                        }

                    }

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {

                            callback: function(value) {
                                return rupiah.format(value);
                            }

                        },

                        grid: {
                            color: '#eeeeee'
                        }

                    },

                    x: {

                        grid: {
                            display: false
                        }

                    }

                }

            }

        });

        window.addEventListener('beforeprint', function () {
            chart.resize(650, 260);
        });

        window.addEventListener('afterprint', function () {
            chart.resize();
        });

    });
</script>

@endsection
