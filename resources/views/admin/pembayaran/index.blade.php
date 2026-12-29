
@extends('layouts.admin')

@section('title', 'Data Pembayaran')
@section('page-title', 'Data Pembayaran')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold mb-1">Data Pembayaran</h3>
    <p class="text-secondary">
        Kelola dan verifikasi pembayaran pelanggan Mari Camp.
    </p>
</div>

@php
    $statistik = [
        ['Total Pembayaran', $totalPembayaran, 'bi-wallet2', 'success'],
        ['Menunggu Verifikasi', $menungguVerifikasi, 'bi-clock-history', 'warning'],
        ['Pembayaran Lunas', $lunas, 'bi-check-circle', 'success'],
        ['Total Pendapatan', 'Rp' . number_format($totalPendapatan, 0, ',', '.'), 'bi-cash-stack', 'success'],
    ];

    $statusLabel = [
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'warning'],
        'belum_dibayar' => ['Belum Dibayar', 'secondary'],
        'lunas' => ['Lunas', 'success'],
        'ditolak' => ['Ditolak', 'danger'],
    ];
@endphp

{{-- STATISTIK --}}
<div class="row g-3 mb-4">

    @foreach($statistik as $item)

        <div class="col-md-6 col-xl-3">

            <div class="card border-0 rounded-4 p-4 h-100">

                <i class="bi {{ $item[2] }} fs-3 text-{{ $item[3] }} mb-3"></i>

                <small class="text-secondary">
                    {{ $item[0] }}
                </small>

                <h4 class="fw-bold mt-2 mb-0">
                    {{ $item[1] }}
                </h4>

            </div>

        </div>

    @endforeach

</div>

{{-- DAFTAR PEMBAYARAN --}}
<div class="card border-0 rounded-4 p-4">

    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <h5 class="fw-bold mb-0">
            Daftar Pembayaran
        </h5>

        <form method="GET" class="d-flex gap-2">

            <select name="status" class="form-select">

                <option value="">Semua Status</option>

                @foreach($statusLabel as $key => $item)

                    <option value="{{ $key }}"
                        @selected(request('status') === $key)>

                        {{ $item[0] }}

                    </option>

                @endforeach

            </select>

            <button class="btn text-white"
                    style="background: #1b4332;">

                <i class="bi bi-funnel"></i>
                Filter

            </button>

        </form>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>
                    <th>No</th>
                    <th>Kode Pemesanan</th>
                    <th>Pelanggan</th>
                    <th>Metode</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($pembayarans as $pembayaran)

                    @php
                        $status = $statusLabel[
                            $pembayaran->status_pembayaran
                        ] ?? ['Tidak Diketahui', 'secondary'];
                    @endphp

                    <tr>

                        <td>
                            {{ $pembayarans->firstItem() + $loop->index }}
                        </td>

                        <td class="fw-semibold">
                            {{ $pembayaran->pemesanan?->kode_pemesanan ?? '-' }}
                        </td>

                        <td>
                            {{ $pembayaran->pemesanan?->nama_pelanggan ?? '-' }}
                        </td>

                        <td>
                            {{ ucwords(str_replace('_', ' ', $pembayaran->metode_pembayaran)) }}
                        </td>

                        <td class="fw-semibold">
                            Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                        </td>

                        <td>

                            <span class="badge text-bg-{{ $status[1] }}">
                                {{ $status[0] }}
                            </span>

                        </td>

                        <td>

                            <a href="{{ route('admin.pembayaran.show', $pembayaran->id) }}"
                               class="btn btn-sm btn-outline-success">

                                <i class="bi bi-eye me-1"></i>
                                Detail

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center py-5">
                            Belum ada data pembayaran.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $pembayarans->links('pagination::bootstrap-5') }}

</div>

@endsection
