
@extends('layouts.admin')

@section('title', 'Detail Pemesanan')
@section('page-title', 'Detail Pemesanan')

@section('content')

@php
    $statusLabel = [
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'dikonfirmasi' => 'Siap Diambil',
        'sedang_disewa' => 'Sedang Disewa',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    $statusBayar = $pemesanan->pembayaran?->status_pembayaran;

    $metodeBayar = $pemesanan->pembayaran?->metode_pembayaran;
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-1">Detail Pemesanan</h3>

        <p class="text-secondary mb-0">
            Kelola transaksi penyewaan pelanggan.
        </p>

    </div>

    <a href="{{ route('admin.pemesanan.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-1"></i>
        Kembali

    </a>

</div>

<div class="row g-4">

    {{-- INFORMASI BARANG --}}
    <div class="col-lg-8">

        <div class="card border-0 rounded-4 p-4 mb-4">

            <h5 class="fw-bold mb-3">

                <i class="bi bi-receipt text-success me-2"></i>
                Informasi Pemesanan

            </h5>

            <hr>

            <div class="row g-3">

                <div class="col-md-6">

                    <small class="text-secondary">
                        ID Pemesanan
                    </small>

                    <p class="fw-bold">
                        #{{ $pemesanan->id }}
                    </p>

                </div>

                <div class="col-md-6">

                    <small class="text-secondary">
                        Tanggal Transaksi
                    </small>

                    <p class="fw-bold">

                        {{ $pemesanan->created_at->format('d/m/Y H:i') }}

                    </p>

                </div>

            </div>

        </div>

        <div class="card border-0 rounded-4 p-4">

            <h5 class="fw-bold mb-4">

                <i class="bi bi-box-seam text-success me-2"></i>
                Daftar Barang

            </h5>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>Nama Produk</th>
                            <th>Jumlah</th>
                            <th>Harga / Hari</th>
                            <th>Subtotal</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($pemesanan->details as $detail)

                            <tr>

                                <td>{{ $detail->nama_produk }}</td>

                                <td>{{ $detail->jumlah }} unit</td>

                                <td>

                                    Rp{{ number_format($detail->harga, 0, ',', '.') }}

                                </td>

                                <td class="fw-semibold">

                                    Rp{{ number_format($detail->subtotal, 0, ',', '.') }}

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- STATUS DAN TINDAKAN ADMIN --}}
    <div class="col-lg-4">

        <div class="card border-0 rounded-4 p-4 mb-4">

            <h5 class="fw-bold mb-3">
                Status Pembayaran
            </h5>

            <p class="text-secondary mb-2">

                {{ ucwords(str_replace('_', ' ', $metodeBayar ?? '-')) }}

            </p>

            <span class="badge text-bg-{{ $statusBayar === 'lunas' ? 'success' : 'warning' }}">

                {{ ucwords(str_replace('_', ' ', $statusBayar ?? 'belum_dibayar')) }}

            </span>

        </div>

        <div class="card border-0 rounded-4 p-4">

            <h5 class="fw-bold mb-3">
                Status Pemesanan
            </h5>

            <div class="bg-light rounded-3 p-3 mb-4">

                <small class="text-secondary">
                    Status Saat Ini
                </small>

                <h5 class="fw-bold text-success mt-2 mb-0">

                    {{ $statusLabel[$pemesanan->status] ?? $pemesanan->status }}

                </h5>

            </div>

            @if($pemesanan->status === 'menunggu_konfirmasi')

                @if($metodeBayar === 'transfer_bank' && $statusBayar !== 'lunas')

                    <div class="alert alert-warning small">

                        <i class="bi bi-info-circle me-1"></i>

                        Verifikasi pembayaran terlebih dahulu
                        sebelum mengonfirmasi pesanan.

                    </div>

                @endif

                <form action="{{ route('admin.pemesanan.status', $pemesanan->id) }}"
                      method="POST"
                      onsubmit="return confirm('Konfirmasi bahwa barang siap diambil?')">

                    @csrf
                    @method('PATCH')

                    <input type="hidden"
                           name="status"
                           value="dikonfirmasi">

                    <button class="btn text-white w-100 mb-2"
                            style="background: #1b4332;"
                            @disabled(!$pemesanan->pembayaran || ($metodeBayar === 'transfer_bank' && $statusBayar !== 'lunas'))>

                        <i class="bi bi-check-circle me-1"></i>
                        Konfirmasi Pesanan

                    </button>

                </form>

            @elseif($pemesanan->status === 'dikonfirmasi')

                <div class="alert alert-success small">

                    Pesanan telah dikonfirmasi.
                    Pelanggan dapat mengambil barang
                    sesuai jadwal penyewaan.

                </div>

                <form action="{{ route('admin.pemesanan.status', $pemesanan->id) }}"
                      method="POST"
                      onsubmit="return confirm('Barang sudah diambil pelanggan?')">

                    @csrf
                    @method('PATCH')

                    <input type="hidden"
                           name="status"
                           value="sedang_disewa">

                    <button class="btn btn-primary w-100 mb-2"
                            @disabled($statusBayar !== 'lunas')>

                        <i class="bi bi-box-arrow-up me-1"></i>
                        Barang Sudah Diambil

                    </button>

                </form>

                @if($statusBayar !== 'lunas')

                    <small class="text-danger">
                        Pembayaran harus lunas sebelum barang diserahkan.
                    </small>

                @endif

            @elseif($pemesanan->status === 'sedang_disewa')

                <form action="{{ route('admin.pemesanan.status', $pemesanan->id) }}"
                      method="POST"
                      onsubmit="return confirm('Semua barang sudah dikembalikan?')">

                    @csrf
                    @method('PATCH')

                    <input type="hidden"
                           name="status"
                           value="selesai">

                    <button class="btn btn-success w-100">

                        <i class="bi bi-check-circle me-1"></i>
                        Barang Sudah Dikembalikan

                    </button>

                </form>

            @elseif($pemesanan->status === 'selesai')

                <div class="alert alert-success mb-0">

                    <i class="bi bi-check-circle-fill me-1"></i>
                    Penyewaan telah selesai.

                </div>

            @elseif($pemesanan->status === 'dibatalkan')

                <div class="alert alert-danger mb-0">
                    Pemesanan telah dibatalkan.
                </div>

            @endif

            {{-- TOMBOL BATALKAN --}}
            @if(in_array($pemesanan->status, ['menunggu_konfirmasi', 'dikonfirmasi']) && $statusBayar !== 'lunas')

                <form action="{{ route('admin.pemesanan.status', $pemesanan->id) }}"
                      method="POST"
                      class="mt-2"
                      onsubmit="return confirm('Yakin ingin membatalkan pesanan?')">

                    @csrf
                    @method('PATCH')

                    <input type="hidden"
                           name="status"
                           value="dibatalkan">

                    <button class="btn btn-outline-danger w-100">

                        <i class="bi bi-x-circle me-1"></i>
                        Batalkan Pesanan

                    </button>

                </form>

            @endif

        </div>

    </div>

</div>

@endsection
