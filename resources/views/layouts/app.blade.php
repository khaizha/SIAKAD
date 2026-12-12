<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIAKAD') — SIAKAD UNJANI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --siakad-navy: #0F294A;
            --siakad-bg: #F4F6F9;
        }

        body {
            background: var(--siakad-bg);
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: var(--siakad-navy);
            color: #fff;
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .sidebar .nav-link,
        .offcanvas .nav-link {
            color: rgba(255, 255, 255, .82);
            border-radius: .6rem;
            padding: .65rem .8rem;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover,
        .offcanvas .nav-link.active,
        .offcanvas .nav-link:hover {
            background: rgba(255, 255, 255, .12);
            color: #fff;
        }

        .offcanvas.siakad-offcanvas {
            background: var(--siakad-navy);
            color: #fff;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        <aside class="sidebar d-none d-lg-flex flex-column">
            <div class="px-3 py-4">
                <div class="fw-semibold">SIAKAD</div>
                <div class="small text-white-50">Universitas Jenderal Achmad Yani</div>
            </div>
            @include('layouts.partials.sidebar-nav')
            <div class="mt-auto p-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-grow-1 d-flex flex-column min-vh-100">
            <nav class="navbar bg-white border-bottom px-3 px-lg-4">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuMahasiswa" aria-controls="menuMahasiswa" aria-label="Buka menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <span class="navbar-brand mb-0 h6">@yield('heading', 'SIAKAD')</span>
                </div>
                <div class="d-flex align-items-center gap-2 small">
                    <i class="bi bi-person-circle"></i>
                    <span>{{ auth()->user()->name }}</span>
                </div>
            </nav>

            <main class="container-fluid py-4 px-3 px-lg-4">
                @yield('content')
            </main>
        </div>
    </div>

    <div class="offcanvas offcanvas-start siakad-offcanvas d-lg-none" tabindex="-1" id="menuMahasiswa" aria-labelledby="menuMahasiswaLabel">
        <div class="offcanvas-header">
            <h2 class="offcanvas-title h5" id="menuMahasiswaLabel">SIAKAD</h2>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            @include('layouts.partials.sidebar-nav')
            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">Keluar</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
