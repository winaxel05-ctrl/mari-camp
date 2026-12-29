
@extends('layouts.admin')

@section('title', 'Detail Pembayaran')
@section('page-title', 'Detail Pembayaran')

@section('content')

@php
    $pemesanan = $pembayaran->pemesanan;

    $status = $pembayaran->status_pembayaran;
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold mb-1">Detail Pembayaran</h3>
        <p class="text-secondary mb-0">
            Periksa dan verifikasi pembayaran pelanggan.
        </p>
    </div>

    <a href="{{ route('admin.pembayaran.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left"></i>
        Kembali

    </a>

</div>

<div class="row g-4">

    {{-- INFORMASI PEMBAYARAN --}}
    <div class="col-lg-7">

        <div class="card border-0 rounded-4 p-4 mb-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-person text-success me-2"></i>
                Informasi Pelanggan
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-secondary">Nama Pelanggan</small>
                    <p class="fw-semibold">
                        {{ $pemesanan->nama_pelanggan }}
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Nomor HP</small>
                    <p class="fw-semibold">
                        {{ $pemesanan->no_hp }}
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Kode Pemesanan</small>
                    <p class="fw-semibold">
                        {{ $pemesanan->kode_pemesanan }}
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Durasi Penyewaan</small>
                    <p class="fw-semibold">
                        {{ $pemesanan->durasi }} Hari
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Tanggal Pengambilan</small>
                    <p class="fw-semibold">
                        {{ \Carbon\Carbon::parse($pemesanan->tanggal_pengambilan)->format('d/m/Y') }}
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Tanggal Pengembalian</small>
                    <p class="fw-semibold">
                        {{ \Carbon\Carbon::parse($pemesanan->tanggal_pengembalian)->format('d/m/Y') }}
                    </p>
                </div>

            </div>

        </div>

        {{-- BUKTI TRANSFER --}}
        <div class="card border-0 rounded-4 p-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-image text-success me-2"></i>
                Bukti Pembayaran
            </h5>

            @if($pembayaran->bukti_pembayaran)

                <div class="text-center">

                    <img src="{{ route('admin.pembayaran.bukti', $pembayaran->id) }}"
                         class="img-fluid rounded-3 border"
                         style="max-height: 450px; object-fit: contain;"
                         alt="Bukti Transfer Pelanggan">

                </div>

                <a href="{{ route('admin.pembayaran.bukti', $pembayaran->id) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-outline-success mt-3">

                    <i class="bi bi-arrows-fullscreen me-1"></i>
                    Lihat Ukuran Penuh

                </a>

            @else

                <div class="text-center text-secondary py-4">

                    <i class="bi bi-receipt fs-1"></i>

                    <p class="mt-3 mb-0">
                        Tidak ada bukti transfer.
                    </p>

                </div>

            @endif

        </div>

    </div>

    {{-- VERIFIKASI --}}
    <div class="col-lg-5">

        <div class="card border-0 rounded-4 p-4 mb-4">

            <h5 class="fw-bold mb-3">
                Ringkasan Pembayaran
            </h5>

            <small class="text-secondary">Total Pembayaran</small>

            <h2 class="fw-bold text-success mt-2">
                Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
            </h2>

            <hr>

            <small class="text-secondary">Metode Pembayaran</small>

            <p class="fw-semibold mt-2">
                {{ ucwords(str_replace('_', ' ', $pembayaran->metode_pembayaran)) }}
            </p>

            <small class="text-secondary">Status Pembayaran</small>

            <div class="mt-2">

                <span class="badge text-bg-{{ $status === 'lunas' ? 'success' : ($status === 'ditolak' ? 'danger' : 'warning') }}">

                    {{ ucwords(str_replace('_', ' ', $status)) }}

                </span>

            </div>

        </div>

        <div class="card border-0 rounded-4 p-4">

            <h5 class="fw-bold mb-3">
                Verifikasi Pembayaran
            </h5>

            @if($pemesanan->status === 'dibatalkan')

                <div class="alert alert-danger mb-0">
                    Pemesanan telah dibatalkan.
                </div>

            @elseif($status === 'menunggu_verifikasi' ||
                ($status === 'belum_dibayar' &&
                 $pembayaran->metode_pembayaran === 'bayar_di_tempat' &&
                 $pemesanan->status === 'dikonfirmasi'))

                <form action="{{ route('admin.pembayaran.verifikasi', $pembayaran->id) }}"
                      method="POST">

                    @csrf
                    @method('PATCH')

                    <div class="mb-3">

                        <label class="form-label">
                            Catatan Admin
                        </label>

                        <textarea name="catatan_admin"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Masukkan catatan jika diperlukan...">{{ old('catatan_admin') }}</textarea>

                        @error('catatan_admin')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <button type="submit"
                            name="status_pembayaran"
                            value="lunas"
                            class="btn text-white w-100 mb-2"
                            style="background: #1b4332;"
                            onclick="return confirm('Pastikan pembayaran benar-benar sudah diterima. Lanjutkan?')">

                        <i class="bi bi-check-circle me-1"></i>

                        {{ $pembayaran->metode_pembayaran === 'bayar_di_tempat'
                            ? 'Terima Pembayaran Tunai'
                            : 'Verifikasi Pembayaran' }}

                    </button>

                    @if($pembayaran->metode_pembayaran === 'transfer_bank')

                        <button type="submit"
                                name="status_pembayaran"
                                value="ditolak"
                                class="btn btn-outline-danger w-100"
                                onclick="return confirm('Yakin ingin menolak pembayaran?')">

                            <i class="bi bi-x-circle me-1"></i>
                            Tolak Pembayaran

                        </button>

                    @endif

                </form>

            @elseif($status === 'lunas')

                <div class="alert alert-success">

                    <i class="bi bi-check-circle-fill me-1"></i>
                    Pembayaran telah diverifikasi.

                </div>

            @elseif($status === 'ditolak')

                <div class="alert alert-danger">

                    Pembayaran ditolak.

                    <hr>

                    {{ $pembayaran->catatan_admin }}

                </div>

            @else

                <div class="alert alert-warning">

                    Pembayaran belum dapat diverifikasi.
                    Untuk pembayaran tunai, konfirmasi pesanan terlebih dahulu.

                </div>

            @endif

            <a href="{{ route('admin.pemesanan.show', $pemesanan->id) }}"
               class="btn btn-outline-success w-100 mt-3">

                <i class="bi bi-bag-check me-1"></i>
                Lihat Detail Pemesanan

            </a>

        </div>

    </div>

</div>

@endsection
