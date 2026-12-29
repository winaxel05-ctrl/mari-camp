
@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold mb-1">Tambah Produk</h3>
        <p class="text-secondary mb-0">
            Tambahkan peralatan camping baru ke katalog Mari Camp.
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
        <i class="bi bi-box-seam text-success me-2"></i>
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

    <form action="{{ route('admin.produk.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="row g-4">

            <div class="col-lg-7">

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Nama Produk <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama"
                           class="form-control py-2"
                           placeholder="Contoh: Tenda 4 Person"
                           value="{{ old('nama') }}"
                           required>

                </div>

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Kategori <span class="text-danger">*</span>
                    </label>

                    <select name="kategori"
                            class="form-select py-2"
                            required>

                        <option value="">Pilih Kategori</option>

                        @foreach($kategoris as $kategori)

                            <option value="{{ $kategori }}"
                                @selected(old('kategori') == $kategori)>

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
                                   min="1"
                                   value="{{ old('harga') }}"
                                   placeholder="50000"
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
                                   min="0"
                                   value="{{ old('stok') }}"
                                   placeholder="10"
                                   required>

                            <span class="input-group-text">Unit</span>

                        </div>

                    </div>

                </div>

                <div class="alert alert-success mt-4 small">

                    <i class="bi bi-info-circle me-1"></i>

                    Rating dan jumlah ulasan akan diperoleh
                    dari ulasan pelanggan.

                </div>

            </div>

            <div class="col-lg-5">

                <label class="form-label fw-semibold">
                    Foto Produk <span class="text-danger">*</span>
                </label>

                <div class="rounded-4 text-center p-4 mb-3"
                     style="border: 2px dashed #b7c9be;
                            background: #f7faf8;">

                    <div id="placeholderFoto">

                        <i class="bi bi-cloud-arrow-up text-success"
                           style="font-size: 55px;"></i>

                        <h6 class="fw-bold mt-2">
                            Upload Foto Produk
                        </h6>

                        <small class="text-secondary">
                            JPG, JPEG, PNG, WEBP
                        </small>

                    </div>

                    <img id="previewFoto"
                         class="img-fluid rounded-3 d-none"
                         style="max-height: 220px; object-fit: contain;"
                         alt="Preview produk">

                </div>

                <input type="file"
                       name="gambar"
                       id="gambar"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp"
                       required>

                <small class="text-secondary">
                    Ukuran maksimal 2 MB.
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

                <i class="bi bi-save me-1"></i>
                Simpan Produk

            </button>

        </div>

    </form>

</div>

<script>
    document.getElementById('gambar').addEventListener('change', function () {

        const file = this.files[0];
        const preview = document.getElementById('previewFoto');
        const placeholder = document.getElementById('placeholderFoto');

        if (file) {

            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                placeholder.classList.add('d-none');
            };

            reader.readAsDataURL(file);

        } else {
            preview.classList.add('d-none');
            placeholder.classList.remove('d-none');
        }

    });
</script>

@endsection
