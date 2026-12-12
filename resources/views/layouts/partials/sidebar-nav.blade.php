<nav class="nav flex-column gap-1 px-2">
    @if (auth()->user()?->role === 'mahasiswa')
        <a href="{{ route('mahasiswa.dashboard') }}"
           class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>
        </a>
    @endif
</nav>
