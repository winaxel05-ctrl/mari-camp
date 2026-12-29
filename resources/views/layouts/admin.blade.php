
<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin') | Mari Camp</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>

        :root {
            --primary: #1b4332;
            --secondary: #40916c;
            --background: #f5f1e8;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--background);
            color: #212529;
            margin: 0;
            font-size: 14px;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: var(--primary);
            position: fixed;
            top: 0;
            left: 0;
            color: white;
            display: flex;
            flex-direction: column;
            padding: 25px 18px;
            overflow-y: auto;
            z-index: 1050;
            transition: transform 0.3s;
        }

        .sidebar-brand {
            font-size: 25px;
            font-weight: 700;
            color: white;
            text-decoration: none;
            padding: 5px 12px;
        }

        .sidebar-subtitle {
            font-size: 10px;
            letter-spacing: 2px;
            color: #95d5b2;
            margin: 10px 12px 30px;
        }

        .menu-label {
            color: #95d5b2;
            font-size: 10px;
            letter-spacing: 1.5px;
            margin: 20px 12px 10px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            margin-bottom: 5px;
            border-radius: 9px;
            text-decoration: none;
            color: #e1ece5;
            transition: 0.2s;
        }

        .sidebar-link i {
            font-size: 18px;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: var(--secondary);
            color: white;
        }

        .sidebar-link.disabled {
            opacity: 0.5;
            cursor: default;
        }

        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 18px 30px;
            border-bottom: 1px solid #eeeeee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-avatar {
            width: 42px;
            height: 42px;
            background: #d8f3dc;
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .main-content {
            padding: 30px;
        }

        .sidebar-toggle {
            display: none;
        }

        @media (max-width: 991px) {

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: inline-block;
            }

            .main-content {
                padding: 20px;
            }

            .topbar {
                padding: 15px 20px;
            }
        }

    </style>

    @stack('styles')

</head>

<body>

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="adminSidebar">

        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-brand">

            <i class="bi bi-tree-fill"></i>
            Mari Camp

        </a>

        <div class="sidebar-subtitle">
            ADMINISTRATOR PANEL
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

            <i class="bi bi-grid-1x2-fill"></i>
            Dashboard

        </a>

        <a href="{{ route('admin.produk.index') }}"
   class="sidebar-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">

    <i class="bi bi-box-seam"></i>
    Data Produk

</a>

       <a href="{{ route('admin.pemesanan.index') }}"
   class="sidebar-link {{ request()->routeIs('admin.pemesanan.*') ? 'active' : '' }}">

    <i class="bi bi-bag-check"></i>
    Pemesanan

</a>

        
<a href="{{ route('admin.pembayaran.index') }}"
   class="sidebar-link {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">

    <i class="bi bi-wallet2"></i>
    Pembayaran

<a href="{{ route('admin.pelanggan.index') }}"
   class="sidebar-link {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">

    <i class="bi bi-people"></i>
    Data Pelanggan

</a>

        <a href="{{ route('admin.ulasan.index') }}"
   class="sidebar-link {{ request()->routeIs('admin.ulasan.*') ? 'active' : '' }}">

    <i class="bi bi-star"></i>
    Rating & Ulasan

</a>

        

        <div class="menu-label">LAPORAN</div>

        <a href="{{ route('admin.laporan.index') }}"
   class="sidebar-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">

    <i class="bi bi-bar-chart-line"></i>
    Laporan Transaksi

</a>

        <div class="mt-auto pt-4">

            <a href="{{ route('home') }}"
               class="sidebar-link">

                <i class="bi bi-globe"></i>
                Lihat Website

            </a>

            <form action="{{ route('logout') }}" method="POST">

                @csrf

                <button type="submit"
                        class="btn btn-outline-light w-100 mt-2">

                    <i class="bi bi-box-arrow-right me-2"></i>
                    Keluar

                </button>

            </form>

        </div>

    </aside>

    {{-- HALAMAN UTAMA --}}
    <div class="main-wrapper">

        <header class="topbar">

            <div class="d-flex align-items-center gap-3">

                <button class="btn btn-outline-success sidebar-toggle"
                        id="sidebarToggle"
                        type="button"
                        aria-label="Buka menu"
                        aria-controls="adminSidebar"
                        aria-expanded="false">

                    <i class="bi bi-list"></i>

                </button>

                <div>

                    <h5 class="fw-bold mb-1">
                        @yield('page-title', 'Dashboard')
                    </h5>

                    <small class="text-secondary">
                        Sistem CRM Mari Camp
                    </small>

                </div>

            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="text-end d-none d-sm-block">

                    <div class="fw-semibold">
                        {{ Auth::user()->name }}
                    </div>

                    <small class="text-secondary">
                        Administrator
                    </small>

                </div>

                <div class="admin-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

            </div>

        </header>

        <main class="main-content">

            @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

            @endif

            @if(session('error'))

                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>

            @endif

            @yield('content')

        </main>

        <footer class="text-center text-secondary py-4">

            <small>
                &copy; {{ date('Y') }} Mari Camp.
                Administrator Panel.
            </small>

        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        const sidebar = document.getElementById('adminSidebar');
        const toggle = document.getElementById('sidebarToggle');

        toggle.addEventListener('click', function () {
            const opened = sidebar.classList.toggle('show');
            toggle.setAttribute('aria-expanded', opened);
        });

        document.addEventListener('click', function (event) {
            if (window.innerWidth <= 991 &&
                !sidebar.contains(event.target) &&
                !toggle.contains(event.target)) {

                sidebar.classList.remove('show');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });

    </script>

    @stack('scripts')

</body>
</html>
