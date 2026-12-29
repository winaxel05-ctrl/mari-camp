
@extends('layouts.admin')

@section('title', 'Data Pemesanan')
@section('page-title', 'Data Pemesanan')

@section('content')

<div class="mb-4">

    <h3 class="fw-bold mb-1">Data Pemesanan</h3>

    <p class="text-secondary">
        Kelola seluruh transaksi penyewaan Mari Camp.
    </p>

</div>

{{-- STATISTIK PEMESANAN --}}
<div class="row row-cols-2 row-cols-lg-5 g-3 mb-4">

    @php
        $statistik = [
            ['Total Pemesanan', $totalPemesanan, 'bi-bag', 'success'],
            ['Menunggu Konfirmasi', $menungguKonfirmasi, 'bi-clock', 'warning'],
            ['Siap Diambil', $siapDiambil, 'bi-box-seam', 'primary'],
            ['Sedang Disewa', $sedangDisewa, 'bi-tent', 'info'],
            ['Selesai', $selesai, 'bi-check-circle', 'success'],
        ];

        $statusLabel = [
            'menunggu_konfirmasi' => ['Menunggu Konfirmasi', 'warning'],
            'dikonfirmasi' => ['Siap Diambil', 'primary'],
            'sedang_disewa' => ['Sedang Disewa', 'info'],
            'selesai' => ['Selesai', 'success'],
            'dibatalkan' => ['Dibatalkan', 'danger'],
        ];
    @endphp

    @foreach($statistik as $item)

        <div class="col">

            <div class="card border-0 rounded-4 p-3 h-100">

                <div class="text-{{ $item[3] }} mb-3">

                    <i class="bi {{ $item[2] }} fs-3"></i>

                </div>

                <small class="text-secondary">
                    {{ $item[0] }}
                </small>

                <h3 class="fw-bold mt-2">
                    {{ $item[1] }}
                </h3>

            </div>

        </div>

    @endforeach

</div>

{{-- TABEL PEMESANAN --}}
<div class="card border-0 rounded-4 p-4">

    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <h5 class="fw-bold mb-0">
            Daftar Pemesanan Pelanggan
        </h5>

        <form method="GET"
              action="{{ route('admin.pemesanan.index') }}"
              class="d-flex gap-2">

            <select name="status" class="form-select">

                <option value="">Semua Status</option>

                @foreach($statusLabel as $key => $item)

                    <option value="{{ $key }}"
                        @selected(request('status') == $key)>

                        {{ $item[0] }}

                    </option>

                @endforeach

            </select>

            <button type="submit"
                    class="btn text-white"
                    style="background: #1b4332;">

                <i class="bi bi-funnel"></i>
                Filter

            </button>

            <a href="{{ route('admin.pemesanan.index') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>

        </form>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>
                    <th>No</th>
                    <th>ID Pemesanan</th>
                    <th>Jumlah Barang</th>
                    <th>Tanggal Transaksi</th>
                    <th>Pembayaran</th>
                    <th>Status Pemesanan</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($pemesanans as $pemesanan)

                   
@php
    $status = $statusLabel[$pemesanan->status]
        ?? [$pemesanan->status, 'secondary'];

    $statusBayar = $pemesanan->pembayaran?->status_pembayaran
        ?? 'belum_dibayar';
@endphp

                    

                    <tr>

                        <td>
                            {{ $pemesanans->firstItem() + $loop->index }}
                        </td>

                        <td class="fw-semibold">
                            #{{ $pemesanan->id }}
                        </td>

                        <td>
                            {{ $pemesanan->details->sum('jumlah') }} unit
                        </td>

                        <td>
                            {{ $pemesanan->created_at->format('d/m/Y') }}
                        </td>

                        <td>

                            <span class="badge text-bg-{{ $statusBayar === 'lunas' ? 'success' : 'warning' }}">

                                {{ ucwords(str_replace('_', ' ', $statusBayar)) }}

                            </span>

                        </td>

                        <td>

                            <span class="badge text-bg-{{ $status[1] }}">
                                {{ $status[0] }}
                            </span>

                        </td>

                        <td>

                            <a href="{{ route('admin.pemesanan.show', $pemesanan->id) }}"
                               class="btn btn-sm btn-outline-success">

                                <i class="bi bi-eye me-1"></i>
                                Detail

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center py-5">

                            <i class="bi bi-inbox fs-1 text-secondary"></i>

                            <h6 class="fw-bold mt-3">
                                Belum Ada Pemesanan
                            </h6>

                            <p class="text-secondary">
                                Data pemesanan pelanggan akan muncul di sini.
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
