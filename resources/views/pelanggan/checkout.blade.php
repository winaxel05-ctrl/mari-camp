
@extends('layouts.app')

@section('title', 'Checkout Penyewaan')

@section('content')

<section class="py-5" style="background: #f5f1e8;">

    <div class="container">

        <a href="{{ route('keranjang.index') }}"
           class="text-success text-decoration-none">

            <i class="bi bi-arrow-left"></i>
            Kembali ke Keranjang

        </a>

        <h2 class="fw-bold mt-3">Checkout Penyewaan</h2>

        <p class="text-secondary mb-4">
            Lengkapi informasi untuk memulai petualanganmu.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row g-4">

                <div class="col-lg-8">

                    {{-- INFORMASI PELANGGAN --}}
                    <div class="card border-0 rounded-4 p-4 mb-4">

                        <h5 class="fw-bold mb-4">
                            <i class="bi bi-person-circle me-2"></i>
                            Informasi Pelanggan
                        </h5>

                        <div class="mb-3">
                            <label class="form-label">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   name="nama_pelanggan"
                                   class="form-control"
                                   value="{{ old('nama_pelanggan', Auth::user()->name) }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Nomor WhatsApp
                            </label>

                            <input type="tel"
                                   name="no_hp"
                                   class="form-control"
                                   value="{{ old('no_hp') }}"
                                   placeholder="08xxxxxxxxxx"
                                   required>
                        </div>

                        <div>
                            <label class="form-label">
                                Alamat Lengkap
                            </label>

                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"
                                      required>{{ old('alamat') }}</textarea>
                        </div>

                    </div>

                    {{-- INFORMASI PENYEWAAN --}}
                    <div class="card border-0 rounded-4 p-4 mb-4">

                        <h5 class="fw-bold mb-4">
                            <i class="bi bi-calendar-event me-2"></i>
                            Informasi Penyewaan
                        </h5>

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label class="form-label">
                                    Tanggal Pengambilan
                                </label>

                                <input type="date"
                                       name="tanggal_pengambilan"
                                       id="tanggal_pengambilan"
                                       class="form-control"
                                       min="{{ now()->toDateString() }}"
                                       value="{{ old('tanggal_pengambilan') }}"
                                       required>

                            </div>

                            <div class="col-md-6">

                                <label class="form-label">
                                    Tanggal Pengembalian
                                </label>

                                <input type="date"
                                       name="tanggal_pengembalian"
                                       id="tanggal_pengembalian"
                                       class="form-control"
                                       value="{{ old('tanggal_pengembalian') }}"
                                       required>

                            </div>

                        </div>

                        <div class="alert alert-success mt-3">
                            Durasi Penyewaan:
                            <strong id="durasi">0 Hari</strong>
                        </div>

                        <label class="form-label">
                            Catatan Tambahan (Opsional)
                        </label>

                        <textarea name="catatan"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Tambahkan catatan jika diperlukan">{{ old('catatan') }}</textarea>

                    </div>

                    {{-- METODE PEMBAYARAN --}}
                    <div class="card border-0 rounded-4 p-4 mb-4">

                        <h5 class="fw-bold mb-4">
                            <i class="bi bi-wallet2 me-2"></i>
                            Metode Pembayaran
                        </h5>

                        <label class="border rounded-3 p-3 mb-3 d-block">

                            <input type="radio"
                                   name="metode_pembayaran"
                                   value="transfer_bank"
                                   class="form-check-input me-2"
                                   @checked(old('metode_pembayaran', 'transfer_bank') === 'transfer_bank')>

                            <i class="bi bi-bank me-2"></i>

                            <strong>Transfer Bank</strong>

                            <div class="small text-secondary mt-2">
                                Transfer melalui rekening bank
                                dan upload bukti pembayaran.
                            </div>

                        </label>

                        <label class="border rounded-3 p-3 mb-3 d-block">

                            <input type="radio"
                                   name="metode_pembayaran"
                                   value="bayar_di_tempat"
                                   class="form-check-input me-2"
                                   @checked(old('metode_pembayaran') === 'bayar_di_tempat')>

                            <i class="bi bi-cash-stack me-2"></i>

                            <strong>Bayar di Tempat (COD)</strong>

                            <div class="small text-secondary mt-2">
                                Bayar saat mengambil peralatan.
                            </div>

                        </label>

                        {{-- INFORMASI TRANSFER --}}
                        <div id="transferBox">

                            <div class="p-4 rounded-3 mb-3"
                                 style="background: #e8f3eb;">

                                <small class="text-secondary">
                                    Rekening Tujuan
                                </small>

                                <h5 class="fw-bold mt-2">
                                    <p>Bank BRI (99020485583853)</p>
                                    Bank BCA (58295252525232)
                                </h5>


                                <p class="mb-0">
                                    Atas Nama: Rahul Germany
                                </p>

                            </div>

                            <label class="form-label fw-bold">
                                Upload Bukti Pembayaran
                            </label>

                            <input type="file"
                                   name="bukti_pembayaran"
                                   id="bukti_pembayaran"
                                   class="form-control"
                                   accept="image/jpeg,image/png">

                            <small class="text-secondary">
                                Format JPG, JPEG, PNG.
                                Maksimal 2 MB.
                            </small>

                            <div class="mt-3">

                                <img id="previewBukti"
                                     class="img-fluid rounded d-none"
                                     style="max-height: 250px;"
                                     alt="Preview bukti pembayaran">

                            </div>

                        </div>

                        {{-- INFORMASI COD --}}
                        <div id="codBox"
                             class="alert alert-info d-none">

                            Silakan melakukan pembayaran
                            saat mengambil peralatan di Mari Camp.

                            Tidak perlu upload bukti pembayaran.

                        </div>

                    </div>

                </div>

                {{-- RINGKASAN PESANAN --}}
                <div class="col-lg-4">

                    <div class="card border-0 rounded-4 p-4 sticky-top"
                         style="top: 100px;">

                        <h5 class="fw-bold mb-4">
                            Ringkasan Pesanan
                        </h5>

                        @foreach($keranjangs as $item)

                            <div class="d-flex gap-3 mb-3">

                                <img src="{{ asset('images/produk/' . $item->produk->gambar) }}"
                                     class="rounded"
                                     style="width: 65px; height: 65px; object-fit: contain;">

                                <div class="flex-grow-1">

                                    <div class="fw-semibold small">
                                        {{ $item->produk->nama }}
                                    </div>

                                    <small class="text-secondary">
                                        {{ $item->jumlah }} unit
                                    </small>

                                    <div class="text-success fw-bold small">
                                        Rp{{ number_format($item->produk->harga * $item->jumlah, 0, ',', '.') }}
                                        / hari
                                    </div>

                                </div>

                            </div>

                        @endforeach

                        <hr>

                        <div class="d-flex justify-content-between mb-3">

                            <span>Subtotal / Hari</span>

                            <strong>
                                Rp{{ number_format($subtotal, 0, ',', '.') }}
                            </strong>

                        </div>

                        <div class="d-flex justify-content-between">

                            <span>Durasi Sewa</span>

                            <strong id="durasiRingkasan">
                                0 Hari
                            </strong>

                        </div>

                        <hr>

                        <small class="text-secondary">
                            Total Pembayaran
                        </small>

                        <h3 id="totalPembayaran"
                            class="fw-bold mt-2 mb-4"
                            style="color: #1b4332;">

                            Rp0

                        </h3>

                        <button type="submit"
                                id="btnPesan"
                                class="btn text-white w-100 py-3"
                                style="background: #1b4332;"
                                disabled>

                            <i class="bi bi-check-circle me-2"></i>
                            Buat Pesanan

                        </button>

                        <small class="text-secondary text-center mt-3">
                            Pesanan akan dikonfirmasi oleh admin Mari Camp.
                        </small>

                    </div>

                </div>

            </div>

        </form>

    </div>

</section>

@endsection

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const subtotal = @json($subtotal);

    const pengambilan = document.getElementById('tanggal_pengambilan');
    const pengembalian = document.getElementById('tanggal_pengembalian');

    const durasi = document.getElementById('durasi');
    const durasiRingkasan = document.getElementById('durasiRingkasan');
    const totalPembayaran = document.getElementById('totalPembayaran');

    const btnPesan = document.getElementById('btnPesan');

    function hitungTotal() {

        let jumlahHari = 0;

        if (pengambilan.value) {

            const minimum = new Date(
                pengambilan.value + 'T00:00:00Z'
            );

            minimum.setUTCDate(minimum.getUTCDate() + 1);

            pengembalian.min = minimum.toISOString().slice(0, 10);
        }

        if (pengambilan.value && pengembalian.value) {

            const mulai = new Date(pengambilan.value);
            const selesai = new Date(pengembalian.value);

            jumlahHari = Math.max(
                0,
                Math.round((selesai - mulai) / 86400000)
            );
        }

        durasi.textContent = jumlahHari + ' Hari';
        durasiRingkasan.textContent = jumlahHari + ' Hari';

        totalPembayaran.textContent =
            'Rp' + (subtotal * jumlahHari).toLocaleString('id-ID');

        btnPesan.disabled = jumlahHari < 1;
    }

    pengambilan.addEventListener('change', hitungTotal);
    pengembalian.addEventListener('change', hitungTotal);

    const metode = document.querySelectorAll(
        'input[name="metode_pembayaran"]'
    );

    const transferBox = document.getElementById('transferBox');
    const codBox = document.getElementById('codBox');
    const bukti = document.getElementById('bukti_pembayaran');

    function ubahMetode() {

        const pilihan = document.querySelector(
            'input[name="metode_pembayaran"]:checked'
        ).value;

        const transfer = pilihan === 'transfer_bank';

        transferBox.classList.toggle('d-none', !transfer);
        codBox.classList.toggle('d-none', transfer);

        bukti.required = transfer;
        bukti.disabled = !transfer;
    }

    metode.forEach(function (item) {
        item.addEventListener('change', ubahMetode);
    });

    bukti.addEventListener('change', function () {

        const preview = document.getElementById('previewBukti');

        if (this.files && this.files[0]) {

            const reader = new FileReader();

            reader.onload = function (event) {
                preview.src = event.target.result;
                preview.classList.remove('d-none');
            };

            reader.readAsDataURL(this.files[0]);

        } else {

            preview.removeAttribute('src');
            preview.classList.add('d-none');
        }
    });

    hitungTotal();
    ubahMetode();

});

</script>

@endpush
