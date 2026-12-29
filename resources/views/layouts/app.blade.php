
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Mari Camp')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F5F1E8;
            color: #212529;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background-color: #1B4332;
            padding: 18px 0;
        }

        .navbar-brand {
            font-size: 26px;
            font-weight: 700;
        }

        .nav-link {
            color: white !important;
            margin-left: 15px;
        }

        .btn-camp {
            background-color: #40916C;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
        }

        .btn-camp:hover {
            background-color: #2D6A4F;
            color: white;
        }

        main {
            flex: 1;
        }

        footer {
            background-color: #1B4332;
            color: white;
            padding: 25px 0;
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">

            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-tree-fill"></i> Mari Camp
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#peralatan">
                            Peralatan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#tentang">
                            Tentang Kami
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">
                            Kontak
                        </a>
                    </li>

                    @guest

                        <li class="nav-item ms-lg-3">
                            <a href="{{ route('login') }}"
                               class="btn btn-camp">
                                Masuk
                            </a>
                        </li>

                        <li class="nav-item ms-lg-2">
                            <a href="{{ route('register') }}"
                               class="btn btn-outline-light">
                                Daftar
                            </a>
                        </li>

                    @else

                        @if(Auth::user()->role === 'admin')

    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2 me-1"></i>
            Dashboard
        </a>
    </li>

@auth
    @if(Auth::user()->role === 'pelanggan')

        <li class="nav-item">

            <a class="nav-link position-relative"
               href="{{ route('keranjang.index') }}">

                <i class="bi bi-cart3"
                   style="font-size: 20px;"></i>

                <span class="badge rounded-pill bg-warning text-dark">

                    {{ \App\Models\Keranjang::where(
                        'user_id', Auth::id()
                    )->sum('jumlah') }}

                </span>

            </a>

        </li>

    @endif
@endauth



@elseif(Auth::user()->role === 'pelanggan')

    <li class="nav-item">
        <a class="nav-link" href="{{ route('pelanggan.dashboard') }}">
            <i class="bi bi-person-circle me-1"></i>
            Akun Saya
        </a>
    </li>

@endif
{{-- MENU KERANJANG --}}
@auth
    @if(Auth::user()->role === 'pelanggan')

        <li class="nav-item me-lg-2">

            <a href="{{ route('keranjang.index') }}"
               class="nav-link text-white"
               title="Keranjang Belanja"
               aria-label="Keranjang Belanja">

                <i class="bi bi-cart3 fs-5"></i>

            </a>

        </li>

    @endif
@endauth
                        <li class="nav-item ms-lg-3">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-box-arrow-right"></i>
                                    Keluar
                                </button>
                            </form>
                        </li>

                    @endguest

                </ul>

            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    
<!-- FOOTER -->
<footer class="text-center" id="kontak">
    <div class="container">

        <h5 class="fw-bold mb-2">Mari Camp</h5>

        <p class="small mb-3">
            Teman terbaik untuk setiap petualanganmu.
        </p>

        <!-- INFORMASI KONTAK -->
        <div class="d-flex flex-wrap justify-content-center gap-3 mb-3"
             style="font-size: 12px; color: #D1E2D8;">

            <!-- ALAMAT -->
            <span>
                <i class="bi bi-geo-alt-fill me-1"
                   style="color: #95D5B2;"></i>
                Yogyakarta, Indonesia
            </span>

            <!-- INSTAGRAM -->
            <a href="https://www.instagram.com/maricamp/"
               target="_blank"
               rel="noopener noreferrer"
               class="text-decoration-none"
               style="color: #D1E2D8;">

                <i class="bi bi-instagram me-1"
                   style="color: #95D5B2;"></i>
                @maricamp
            </a>

            <!-- WHATSAPP -->
            <span>
                <i class="bi bi-whatsapp me-1"
                   style="color: #95D5B2;"></i>
                0812-3099-6161
            </span>

        </div>

        <hr style="border-color: rgba(255,255,255,0.2);">

        <small style="font-size: 11px; color: #D1E2D8;">
            &copy; {{ date('Y') }} Mari Camp.
            All Rights Reserved.
        </small>

    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')


</body>
</html>
