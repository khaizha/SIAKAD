@php
    $active = $active ?? '';

    $menus = [
        ['key' => 'dashboard', 'icon' => '▦', 'label' => 'Dashboard', 'route' => 'admin.dashboard'],
        ['key' => 'mahasiswa', 'icon' => '♙', 'label' => 'Data Mahasiswa', 'route' => 'admin.mahasiswa.index'],
        ['key' => 'dosen', 'icon' => '♧', 'label' => 'Data Dosen', 'route' => 'admin.dosen.index'],
        ['key' => 'mata-kuliah', 'icon' => '▤', 'label' => 'Mata Kuliah', 'route' => 'admin.mata-kuliah.index'],
        ['key' => 'kurikulum', 'icon' => '▣', 'label' => 'Kurikulum', 'route' => 'admin.kurikulum.index'],
        ['key' => 'kelas', 'icon' => '▦', 'label' => 'Data Kelas', 'route' => 'admin.kelas.index'],
        ['key' => 'akun', 'icon' => '⚙', 'label' => 'Akun Pengguna', 'route' => 'admin.akun.index'],
    ];
@endphp

<aside class="w-full bg-slate-900 text-white lg:fixed lg:inset-y-0 lg:left-0 lg:flex lg:w-64 lg:flex-col">
    <div class="flex items-center gap-3 border-b border-slate-700 px-6 py-6">
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-xl font-bold">
            S
        </div>
        <div>
            <h1 class="text-xl font-bold">SIAKAD</h1>
            <p class="text-xs text-slate-400">Sistem Informasi Akademik</p>
        </div>
    </div>

    <div class="px-5 py-5">
        <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
            Menu Utama
        </p>

        <nav class="space-y-2">
            @foreach ($menus as $menu)
                <a href="{{ route($menu['route']) }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm transition
                   {{ $active === $menu['key']
                       ? 'bg-blue-600 font-medium text-white'
                       : 'text-slate-300 hover:bg-slate-800' }}">
                    <span>{{ $menu['icon'] }}</span>
                    {{ $menu['label'] }}
                </a>
            @endforeach
        </nav>
    </div>

    <div class="mt-auto hidden border-t border-slate-700 p-5 lg:block">
        <p class="text-xs text-slate-500">SIAKAD Admin Panel</p>
        <p class="mt-1 text-xs text-slate-400">Versi Pengembangan</p>
    </div>
</aside>
