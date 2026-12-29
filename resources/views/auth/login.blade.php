
@extends('layouts.app')

@section('title', 'Login - Mari Camp')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card border-0 shadow rounded-4 p-4 p-md-5">

                <div class="text-center mb-4">
                    <i class="bi bi-tree-fill text-success"
                       style="font-size: 50px;"></i>

                    <h3 class="fw-bold mt-3">Selamat Datang!</h3>

                    <p class="text-secondary small">
                        Masuk untuk memulai petualanganmu.
                    </p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>

                        <input type="email"
                               name="email"
                               class="form-control py-2"
                               value="{{ old('email') }}"
                               placeholder="Masukkan email"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>

                        <input type="password"
                               name="password"
                               class="form-control py-2"
                               placeholder="Masukkan password"
                               required>
                    </div>

                    <button type="submit" class="btn btn-camp w-100">
                        Masuk
                    </button>

                </form>

                <p class="text-center mt-4 mb-0 small">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                       class="text-success fw-semibold text-decoration-none">
                        Daftar sekarang
                    </a>
                </p>

            </div>
        </div>
    </div>
</div>

@endsection
