@extends('layouts.app')

@section('title', 'Dashboard Pelanggan')

@push('styles')
<style>
    .customer-dashboard {
        background: #f5f1e8;
        min-height: 80vh;
    }

    .welcome-banner {
        background: linear-gradient(120deg, #1b4332, #40916c);
        border-radius: 20px;
        padding: 35px;
        color: white;
    }

    .stat-card {
        background: white;
        border-radius: 18px;
        padding: 24px;
        height: 100%;
        border: 1px solid #eeeeee;
        transition: 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 23px;
        margin-bottom: 18px;
    }

    .history-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
    }

    .order-code {
        color: #1b4332;
        font-weight: 600;
    }

    .table th {
        font-size: 13px;
        color: #6c757d;
        white-space: nowrap;
    }

    .table td {
        font-size: 13px;
        vertical-align: middle;
        padding-top: 18px;
        padding-bottom: 18px;
    }
</style>
@endpush

@section('content')

<section class="customer-dashboard py-5">

    <div class="container">

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">

                <i class="bi bi-check-circle-fill me-2"></i>

                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>

            </div>
        @endif

@if(session('error'))
    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- NOTIFIKASI STATUS PEMESANAN --}}
@foreach($pemesanans as $pesanan)

    @php
        $statusBayar = $pesanan->pembayaran?->status_pembayaran;
        $metodeBayar = $pesanan->pembayaran?->metode_pembayaran;
    @endphp

    @if($pesanan->status === 'dikonfirmasi' &&
        ($statusBayar === 'lunas' ||
         $metodeBayar === 'bayar_di_tempat'))

        <div class="alert alert-success border-0 rounded-4 p-4 mb-4">

            <div class="d-flex align-items-start gap-3">

                <i class="bi bi-bag-check-fill fs-2"></i>

                <div>

                    <h5 class="fw-bold">
                        Pesanan Siap Diambil!
                    </h5>

                    <p class="mb-2">
                        Pesanan kamu telah dikonfirmasi.
                        Silakan mengambil perlengkapan camping
                        di Mari Camp sesuai jadwal pengambilan.
                    </p>

                    <div>
                        <strong>Kode Pesanan:</strong>
                        {{ $pesanan->kode_pemesanan }}
                    </div>

                    <div>
                        <strong>Tanggal Pickup:</strong>
                        {{ $pesanan->tanggal_pengambilan->format('d/m/Y') }}
                    </div>

                    @if($metodeBayar === 'bayar_di_tempat' &&
                        $statusBayar !== 'lunas')

                        <div class="mt-2">
                            Silakan melakukan pembayaran sebesar
                            <strong>
                                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </strong>
                            saat pengambilan barang.
                        </div>

                    @endif

                </div>

            </div>

        </div>

    @elseif($pesanan->status === 'menunggu_konfirmasi' &&
            $statusBayar === 'lunas')

        <div class="alert alert-info border-0 rounded-4 p-4 mb-4">

            <h5 class="fw-bold">
                <i class="bi bi-check-circle-fill me-2"></i>
                Pembayaran Berhasil Diverifikasi!
            </h5>

            <p class="mb-0">
                Pembayaran pesanan
                <strong>{{ $pesanan->kode_pemesanan }}</strong>
                telah diterima. Silakan menunggu konfirmasi
                kesiapan barang dari admin.
            </p>

        </div>

    @elseif($pesanan->status === 'menunggu_konfirmasi' &&
            $statusBayar === 'ditolak')

        <div class="alert alert-danger border-0 rounded-4 p-4 mb-4">

            <h5 class="fw-bold">
                <i class="bi bi-exclamation-circle me-2"></i>
                Pembayaran Ditolak
            </h5>

            <p class="mb-1">
                Bukti pembayaran pesanan
                <strong>{{ $pesanan->kode_pemesanan }}</strong>
                tidak dapat diverifikasi.
            </p>

            <p class="mb-1">
                <strong>Catatan Admin:</strong>
                {{ $pesanan->pembayaran?->catatan_admin ?? '-' }}
            </p>

            <p class="mb-0">
                Silakan hubungi admin Mari Camp.
            </p>

        </div>

    @endif

@endforeach

{{-- AKHIR NOTIFIKASI STATUS PEMESANAN --}}

        {{-- WELCOME BANNER --}}
        <div class="welcome-banner mb-4">

            <div class="row align-items-center">

                <div class="col-md-9">

                    <small style="letter-spacing: 2px; color: #b7e4c7;">
                        CUSTOMER DASHBOARD
                    </small>

                    <h2 class="fw-bold mt-3">
                        Halo, {{ Auth::user()->name }}! 👋
                    </h2>

                    <p class="mb-4">
                        Siap memulai petualangan berikutnya
                        bersama Mari Camp?
                    </p>

                    <a href="{{ route('home') }}#peralatan"
                       class="btn btn-light rounded-pill px-4">

                        Jelajahi Peralatan
                        <i class="bi bi-arrow-right ms-2"></i>

                    </a>

                </div>

                <div class="col-md-3 text-center d-none d-md-block">

                    <i class="bi bi-tree-fill"
                       style="font-size: 110px; opacity: 0.25;">
                    </i>

                </div>

            </div>

        </div>

        {{-- STATISTIK --}}
        <div class="row g-3 mb-4">

            <div class="col-lg-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-bag-check"></i>
                    </div>

                    <p class="text-secondary mb-2">
                        Total Pemesanan
                    </p>

                    <h2 class="fw-bold">
                        {{ $totalPemesanan }}
                    </h2>

                    <small class="text-secondary">
                        Seluruh transaksi kamu
                    </small>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-clock-history"></i>
                    </div>

                    <p class="text-secondary mb-2">
                        Menunggu Konfirmasi
                    </p>

                    <h2 class="fw-bold">
                        {{ $menungguKonfirmasi }}
                    </h2>

                    <small class="text-secondary">
                        Menunggu persetujuan admin
                    </small>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <p class="text-secondary mb-2">
                        Sedang Disewa
                    </p>

                    <h2 class="fw-bold">
                        {{ $sedangDisewa }}
                    </h2>

                    <small class="text-secondary">
                        Penyewaan yang sedang aktif
                    </small>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>

                    <p class="text-secondary mb-2">
                        Pesanan Selesai
                    </p>

                    <h2 class="fw-bold">
                        {{ $pesananSelesai }}
                    </h2>

                    <small class="text-secondary">
                        Penyewaan telah selesai
                    </small>

                </div>

            </div>

        </div>

        {{-- RATING DAN ULASAN --}}
        @php
            $pesananLayakUlas = $pemesanans->filter(fn ($p) =>
                $p->status === 'selesai' && $p->pembayaran?->status_pembayaran === 'lunas'
            );
        @endphp
        @if($pesananLayakUlas->isNotEmpty())
            <div class="history-card mb-4">
                <h5 class="fw-bold mb-1"><i class="bi bi-star-fill text-warning me-2"></i>Rating &amp; Ulasan</h5>
                <p class="text-secondary mb-4">Bagikan pengalaman penyewaan kamu bersama Mari Camp.</p>
                @foreach($pesananLayakUlas as $pesanan)
                    <h6 class="order-code mb-3">{{ $pesanan->kode_pemesanan }}</h6>
                    <div class="row g-3 mb-4">
                        @foreach($pesanan->details->unique('produk_id') as $detail)
                            @php
                                $ulasan = $ulasans->get($pesanan->id . '-' . $detail->produk_id);
                                $formId = 'ulasan-' . $pesanan->id . '-' . $detail->produk_id;
                                $formLama = (string) old('pemesanan_id') === (string) $pesanan->id
                                    && (string) old('produk_id') === (string) $detail->produk_id;
                            @endphp
                            <div class="col-lg-4 col-md-6">
                                <div class="border rounded-4 p-3 h-100">
                                    <h6 class="fw-bold">{{ $detail->nama_produk }}</h6>
                                    @if($ulasan)
                                        <span class="badge text-bg-success mb-2"><i class="bi bi-check-circle me-1"></i>Sudah Diulas</span>
                                        <div class="text-warning mb-2" aria-label="Rating {{ $ulasan->rating }} dari 5">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="bi {{ $i <= $ulasan->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                            @endfor
                                            <span class="text-dark small">{{ $ulasan->rating }}/5</span>
                                        </div>
                                        <p class="text-break">{{ $ulasan->komentar }}</p>
                                        @if(filled($ulasan->balasan_admin))
                                            <div class="bg-light rounded-3 p-3">
                                                <strong class="text-success small">Balasan Admin Mari Camp</strong>
                                                <p class="small mb-0 text-break">{{ $ulasan->balasan_admin }}</p>
                                            </div>
                                        @endif
                                    @elseif($detail->produk)
                                        <form method="POST" action="{{ route('ulasan.store') }}">
                                            @csrf
                                            <input type="hidden" name="pemesanan_id" value="{{ $pesanan->id }}">
                                            <input type="hidden" name="produk_id" value="{{ $detail->produk_id }}">
                                            <fieldset class="mb-3">
                                                <legend class="small fw-semibold">Pilih rating (1–5)</legend>
                                                <div class="d-flex flex-wrap gap-1">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <input type="radio" class="btn-check" name="rating" id="{{ $formId }}-{{ $i }}" value="{{ $i }}" required @checked($formLama && (int) old('rating') === $i)>
                                                        <label class="btn btn-outline-warning btn-sm" for="{{ $formId }}-{{ $i }}"><i class="bi bi-star-fill"></i> {{ $i }}</label>
                                                    @endfor
                                                </div>
                                            </fieldset>
                                            <label class="form-label small fw-semibold" for="{{ $formId }}-komentar">Komentar</label>
                                            <textarea class="form-control mb-3" id="{{ $formId }}-komentar" name="komentar" rows="3" maxlength="1000" required placeholder="Ceritakan pengalaman kamu...">{{ $formLama ? old('komentar') : '' }}</textarea>
                                            <button type="submit" class="btn w-100 text-white" style="background:#1b4332"><i class="bi bi-send me-1"></i> Kirim Ulasan</button>
                                        </form>
                                    @else
                                        <small class="text-secondary">Produk sudah tidak tersedia untuk diulas.</small>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        @endif
{{-- BANTUAN DAN PENGADUAN --}}
<div class="bg-white rounded-3 p-4 mb-4">

    <h6 class="fw-bold" style="color: #1b4332;">
        <i class="bi bi-headset me-2"></i>
        Bantuan & Pengaduan
    </h6>

    <p class="text-secondary small mb-2">
        Jika mengalami kendala dalam pemesanan,
        pembayaran, atau penyewaan, silakan hubungi
        admin Mari Camp melalui WhatsApp.
    </p>

    <p class="fw-semibold mb-0" style="color: #1b4332;">
        WhatsApp: 0838-0068-0027
    </p>

</div>
        {{-- RIWAYAT PEMESANAN --}}
        <div class="history-card">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h5 class="fw-bold mb-1">
                        Riwayat Pemesanan
                    </h5>

                    <small class="text-secondary">
                        Pantau seluruh transaksi penyewaan kamu.
                    </small>

                </div>

                <i class="bi bi-receipt fs-3 text-success"></i>

            </div>

            @if($pemesanans->isEmpty())

                <div class="text-center py-5">

                    <i class="bi bi-inbox text-secondary"
                       style="font-size: 65px;"></i>

                    <h5 class="fw-bold mt-3">
                        Belum Ada Pemesanan
                    </h5>

                    <p class="text-secondary">
                        Yuk, mulai petualangan pertamamu!
                    </p>

                    <a href="{{ route('home') }}#peralatan"
                       class="btn btn-success rounded-pill px-4">

                        Sewa Sekarang

                    </a>

                </div>

            @else

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>Kode Pesanan</th>
                                <th>Peralatan</th>
                                <th>Tanggal Sewa</th>
                                <th>Total Harga</th>
                                <th>Pembayaran</th>
                                <th>Status Bayar</th>
                                <th>Status Pesanan</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($pemesanans as $pesanan)

                                <tr>

                                    <td>

                                        <span class="order-code">
                                            {{ $pesanan->kode_pemesanan }}
                                        </span>

                                        <br>

                                        <small class="text-secondary">
                                            {{ $pesanan->created_at->format('d/m/Y') }}
                                        </small>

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

                                    <td>

                                        {{ $pesanan->tanggal_pengambilan->format('d/m/Y') }}

                                        <br>

                                        {{ $pesanan->tanggal_pengembalian->format('d/m/Y') }}

                                        <br>

                                        <small class="text-secondary">
                                            {{ $pesanan->durasi }} hari
                                        </small>

                                    </td>

                                    <td class="fw-bold text-success">

                                        Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}

                                    </td>

                                    <td>

                                        @if($pesanan->pembayaran?->metode_pembayaran === 'transfer_bank')

                                            <i class="bi bi-bank me-1"></i>
                                            Transfer Bank

                                        @elseif($pesanan->pembayaran?->metode_pembayaran === 'bayar_di_tempat')

                                            <i class="bi bi-cash-stack me-1"></i>
                                            Bayar di Tempat

                                        @else

                                            -

                                        @endif

                                    </td>

                                    <td>

                                        @php
                                            $statusBayar = $pesanan->pembayaran?->status_pembayaran;

                                            $warnaBayar = match($statusBayar) {
                                                'lunas' => 'success',
                                                'menunggu_verifikasi' => 'warning',
                                                'ditolak' => 'danger',
                                                default => 'secondary',
                                            };
                                        @endphp

                                        <span class="badge text-bg-{{ $warnaBayar }}">

                                            {{ ucwords(str_replace('_', ' ', $statusBayar ?? 'belum_dibayar')) }}

                                        </span>

                                    </td>

                                    <td>

                                        @php
                                            $warnaStatus = match($pesanan->status) {
                                                'menunggu_konfirmasi' => 'warning',
                                                'dikonfirmasi' => 'success',
                                                'sedang_disewa' => 'primary',
                                                'selesai' => 'success',
                                                'dibatalkan' => 'danger',
                                                default => 'secondary',
                                            };
                                        @endphp

                                        <span class="badge text-bg-{{ $warnaStatus }}">

                                           {{ $pesanan->status === 'dikonfirmasi'
    ? 'Siap Diambil'
    : ucwords(str_replace('_', ' ', $pesanan->status)) }}

                                        </span>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

    </div>

</section>

@endsection
