<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0F294A">
    <title>@yield('title', 'SIAKAD')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        :root {
            --siakad-navy: #0F294A;
            --siakad-background: #F4F6F9;
        }

        body {
            min-height: 100vh;
            background: var(--siakad-background);
            color: #233247;
        }

        .navbar-siakad {
            min-height: 4.25rem;
            background: var(--siakad-navy);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .brand-mark {
            display: inline-grid;
            width: 2.25rem;
            height: 2.25rem;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 0.6rem;
            background: rgba(255, 255, 255, 0.12);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.06em;
        }

        .sidebar {
            --bs-offcanvas-width: 17rem;
            --bs-offcanvas-bg: var(--siakad-navy);
            --bs-offcanvas-color: #fff;
            z-index: 1045;
            width: 17rem;
            background-color: var(--siakad-navy) !important;
            color: #fff;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            min-height: 2.75rem;
            padding: 0.65rem 0.85rem;
            border-radius: 0.6rem;
            color: rgba(255, 255, 255, 0.78);
            font-weight: 500;
        }

        .sidebar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .sidebar-nav .nav-link.active {
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
            font-weight: 600;
        }

        .sidebar-label {
            color: rgba(255, 255, 255, 0.55);
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.09em;
            text-transform: uppercase;
        }

        .page-content {
            width: 100%;
            max-width: 1440px;
            margin-inline: auto;
        }

        @media (min-width: 992px) {
            .sidebar {
                position: static;
                visibility: visible;
                transform: none;
                background-color: var(--siakad-navy) !important;
                border-top: 0;
                border-right: 1px solid rgba(255, 255, 255, 0.12);
                border-bottom: 0;
                border-left: 0;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100">
    @php($role = Auth::user()->role)

    <nav class="navbar navbar-dark navbar-siakad d-print-none">
        <div class="container-fluid px-3 px-lg-4">
            <div class="d-flex align-items-center gap-2">
                <button
                    class="btn btn-outline-light d-lg-none"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#appSidebar"
                    aria-controls="appSidebar"
                    aria-label="Buka menu navigasi"
                >
                    <span aria-hidden="true">&#9776;</span>
                </button>

                <a class="navbar-brand d-flex align-items-center gap-2 mb-0 fw-semibold"
                   href="{{ route($role . '.dashboard') }}">
                    <span class="brand-mark" aria-hidden="true">SA</span>
                    <span>SIAKAD</span>
                </a>
            </div>

            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <span class="d-none d-sm-inline text-white">
                    {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="app-shell d-lg-flex flex-grow-1">
        <aside
            class="offcanvas-lg offcanvas-start sidebar d-print-none"
            tabindex="-1"
            id="appSidebar"
            aria-labelledby="appSidebarLabel"
        >
            <div class="offcanvas-header d-lg-none border-bottom border-light border-opacity-10">
                <h2 class="offcanvas-title h6 mb-0 text-white" id="appSidebarLabel">
                    Navigasi SIAKAD
                </h2>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="offcanvas"
                    data-bs-target="#appSidebar"
                    aria-label="Tutup menu"
                ></button>
            </div>

            <div class="offcanvas-body d-flex flex-column p-3">
                <p class="sidebar-label mb-2 px-2">
                    Menu {{ ucfirst($role) }}
                </p>

                <nav class="sidebar-nav nav flex-column gap-1" aria-label="Navigasi utama">

                    @if ($role === 'admin')
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                           href="{{ route('admin.dashboard') }}">
                            Dashboard
                        </a>

                        <a class="nav-link {{ request()->routeIs('admin.mahasiswa.*') ? 'active' : '' }}"
                           href="{{ route('admin.mahasiswa.index') }}">
                            Data Mahasiswa
                        </a>

                        <a class="nav-link {{ request()->routeIs('admin.dosen.*') ? 'active' : '' }}"
                           href="{{ route('admin.dosen.index') }}">
                            Data Dosen
                        </a>

                        <a class="nav-link {{ request()->routeIs('admin.mata-kuliah.*') ? 'active' : '' }}"
                           href="{{ route('admin.mata-kuliah.index') }}">
                            Mata Kuliah
                        </a>

                        <a class="nav-link {{ request()->routeIs('admin.kurikulum.*') ? 'active' : '' }}"
                           href="{{ route('admin.kurikulum.index') }}">
                            Kurikulum
                        </a>

                        <a class="nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}"
                           href="{{ route('admin.kelas.index') }}">
                            Data Kelas
                        </a>

                        <a class="nav-link {{ request()->routeIs('admin.akun.*') ? 'active' : '' }}"
                           href="{{ route('admin.akun.index') }}">
                            Akun Pengguna
                        </a>

                    @elseif ($role === 'dosen')
                        <a class="nav-link {{ request()->routeIs('dosen.dashboard') ? 'active' : '' }}"
                           href="{{ route('dosen.dashboard') }}">
                            Dashboard
                        </a>

                        <a class="nav-link" href="#">
                            Jadwal Mengajar
                        </a>

                        <a class="nav-link" href="#">
                            Mahasiswa
                        </a>

                        <a class="nav-link" href="#">
                            Persetujuan KRS
                        </a>

                        <a class="nav-link" href="#">
                            Input Nilai
                        </a>

                    @elseif ($role === 'mahasiswa')
                        <a class="nav-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}"
                           href="{{ route('mahasiswa.dashboard') }}">
                            Dashboard
                        </a>

                        <a class="nav-link {{ request()->routeIs('mahasiswa.krs.*') ? 'active' : '' }}"
                           href="{{ route('mahasiswa.krs.index') }}">
                            KRS
                        </a>

                        <a class="nav-link {{ request()->routeIs('mahasiswa.jadwal.*') ? 'active' : '' }}"
                           href="{{ route('mahasiswa.jadwal.index') }}">
                            Jadwal Kuliah
                        </a>

                        <a class="nav-link {{ request()->routeIs('mahasiswa.nilai.*') ? 'active' : '' }}"
                           href="{{ route('mahasiswa.nilai.index') }}">
                            Nilai
                        </a>

                        <a class="nav-link {{ request()->routeIs('mahasiswa.khs.*') ? 'active' : '' }}"
                           href="{{ route('mahasiswa.khs.index') }}">
                            KHS
                        </a>
                    @endif

                </nav>
            </div>
        </aside>

        <div class="page-column d-flex flex-column flex-grow-1">
            <main class="flex-grow-1 p-3 p-md-4 p-xl-5">
                <div class="page-content">
                    @yield('content')
                </div>
            </main>

            <footer class="border-top bg-white px-3 px-md-4 py-3 text-center text-secondary small d-print-none">
                &copy; {{ date('Y') }} SIAKAD. Sistem Informasi Akademik.
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tYlHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
            crossorigin="anonymous"></script>

    @stack('scripts')
</body>
</html>
