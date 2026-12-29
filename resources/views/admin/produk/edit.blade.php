
@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold mb-1">Edit Produk</h3>

        <p class="text-secondary mb-0">
            Perbarui informasi peralatan camping.
        </p>
    </div>

    <a href="{{ route('admin.produk.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-1"></i>
        Kembali

    </a>

</div>

<div class="card border-0 rounded-4 p-4">

    <h5 class="fw-bold mb-3">

        <i class="bi bi-pencil-square text-success me-2"></i>
        Informasi Produk

    </h5>

    <hr>

    @if($errors->any())

        <div class="alert alert-danger">

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach

        </div>

    @endif

    <form action="{{ route('admin.produk.update', $produk->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row g-4">

            <div class="col-lg-7">

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Nama Produk
                    </label>

                    <input type="text"
                           name="nama"
                           class="form-control py-2"
                           value="{{ old('nama', $produk->nama) }}"
                           required>

                </div>

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Kategori
                    </label>

                    <select name="kategori"
                            class="form-select py-2"
                            required>

                        @foreach($kategoris as $kategori)

                            <option value="{{ $kategori }}"
                                @selected(old('kategori', $produk->kategori) == $kategori)>

                                {{ $kategori }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Harga Sewa / Hari
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">Rp</span>

                            <input type="number"
                                   name="harga"
                                   class="form-control"
                                   value="{{ old('harga', $produk->harga) }}"
                                   min="1"
                                   required>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Jumlah Stok
                        </label>

                        <div class="input-group">

                            <input type="number"
                                   name="stok"
                                   class="form-control"
                                   value="{{ old('stok', $produk->stok) }}"
                                   min="0"
                                   required>

                            <span class="input-group-text">Unit</span>

                        </div>

                    </div>

                </div>

                <div class="row g-3 mt-3">

                    <div class="col-md-6">

                        <div class="bg-light rounded-3 p-3">

                            <small class="text-secondary">
                                Rating Produk
                            </small>

                            <h5 class="fw-bold mt-2 mb-0">

                                <i class="bi bi-star-fill text-warning"></i>

                                {{ $produk->rating }}

                            </h5>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="bg-light rounded-3 p-3">

                            <small class="text-secondary">
                                Jumlah Ulasan
                            </small>

                            <h5 class="fw-bold mt-2 mb-0">
                                {{ $produk->ulasan }}
                            </h5>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-lg-5">

                <label class="form-label fw-semibold">
                    Foto Produk
                </label>

                <div class="rounded-4 text-center p-4 mb-3"
                     style="background: #f7faf8;
                            border: 2px dashed #b7c9be;">

                    <img src="{{ asset('images/produk/' . $produk->gambar) }}"
                         id="previewFoto"
                         class="img-fluid rounded-3"
                         style="height: 220px;
                                width: 100%;
                                object-fit: contain;"
                         alt="{{ $produk->nama }}">

                </div>

                <input type="file"
                       name="gambar"
                       id="gambar"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">

                <small class="text-secondary">

                    Kosongkan jika tidak ingin mengganti foto.
                    Maksimal 2 MB.

                </small>

            </div>

        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('admin.produk.index') }}"
               class="btn btn-outline-secondary px-4">
                Batal
            </a>

            <button type="submit"
                    class="btn text-white px-4"
                    style="background: #1b4332;">

                <i class="bi bi-check-circle me-1"></i>
                Simpan Perubahan

            </button>

        </div>

    </form>

</div>

<script>
    const preview = document.getElementById('previewFoto');
    const fotoLama = preview.src;

    document.getElementById('gambar').addEventListener('change', function () {

        const file = this.files[0];

        if (file) {

            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
            };

            reader.readAsDataURL(file);

        } else {
            preview.src = fotoLama;
        }

    });
</script>

@endsection
