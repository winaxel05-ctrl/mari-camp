
@extends('layouts.app')

@section('title', 'Registrasi - Mari Camp')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card border-0 shadow rounded-4 p-4 p-md-5">

                <div class="text-center mb-4">
                    <i class="bi bi-person-plus-fill text-success"
                       style="font-size: 50px;"></i>

                    <h3 class="fw-bold mt-3">Buat Akun</h3>

                    <p class="text-secondary small">
                        Bergabung dan mulai petualanganmu.
                    </p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('register.process') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               placeholder="Masukkan nama lengkap"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               placeholder="Masukkan email"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Minimal 8 karakter"
                               minlength="8"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Konfirmasi Password</label>

                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Ulangi password"
                               required>
                    </div>

                    <button type="submit" class="btn btn-camp w-100">
                        Daftar Sekarang
                    </button>

                </form>

                <p class="text-center mt-4 mb-0 small">
                    Sudah punya akun?
                    <a href="{{ route('login') }}"
                       class="text-success fw-semibold text-decoration-none">
                        Masuk
                    </a>
                </p>

            </div>
        </div>
    </div>
</div>

@endsection
