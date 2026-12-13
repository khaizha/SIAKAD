<x-dosen.layout
    title="Dashboard Dosen"
    subtitle="Ringkasan aktivitas pengajaran dan perwalian akademik."
    :lecturer="$lecturer"
    :academic-term="$academicTerm"
>
    <!-- Summary Statistics -->
    <section aria-label="Ringkasan Statistik Dosen" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <x-dosen.stat-card
                :label="$stat['label']"
                :value="$stat['value']"
                :description="$stat['description']"
                :tone="$stat['tone']"
            >
                <x-slot:icon>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}" />
                    </svg>
                </x-slot:icon>
            </x-dosen.stat-card>
        @endforeach
    </section>

    <!-- Main Dashboard Grid -->
    <section class="mt-6 grid gap-6 lg:grid-cols-3">
        <!-- Teaching Schedules -->
        <div id="jadwal-mengajar" class="rounded-2xl border border-slate-200/80 bg-white shadow-2xs lg:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Jadwal Mengajar</h2>
                    <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">
                        Daftar mata kuliah yang diampu pada {{ $academicTerm }}.
                    </p>
                </div>

                <x-dosen.status-badge tone="blue">
                    {{ count($schedules) }} Jadwal Aktif
                </x-dosen.status-badge>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3.5 sm:px-6">Mata Kuliah</th>
                            <th class="px-4 py-3.5">Kelas</th>
                            <th class="px-4 py-3.5">Hari</th>
                            <th class="px-4 py-3.5">Waktu</th>
                            <th class="px-4 py-3.5">Ruangan</th>
                            <th class="px-5 py-3.5 text-right sm:px-6">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($schedules as $schedule)
                            <tr class="transition-colors hover:bg-slate-50/80">
                                <td class="px-5 py-4 sm:px-6">
                                    <p class="font-semibold text-slate-900">{{ $schedule['mata_kuliah'] }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        {{ $schedule['kode_mk'] }} &bull; {{ $schedule['sks'] }} SKS
                                    </p>
                                </td>
                                <td class="px-4 py-4 font-medium text-slate-700">
                                    {{ $schedule['kelas'] }}
                                </td>
                                <td class="px-4 py-4 text-slate-700">
                                    {{ $schedule['hari'] }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-slate-600">
                                    {{ $schedule['jam_mulai'] }} - {{ $schedule['jam_selesai'] }}
                                </td>
                                <td class="px-4 py-4">
                                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                        {{ $schedule['ruangan'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right sm:px-6">
                                    <x-dosen.status-badge :tone="$schedule['tone']">
                                        {{ $schedule['status'] }}
                                    </x-dosen.status-badge>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                    Belum ada jadwal mengajar yang terdaftar untuk semester ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sidebar Widgets -->
        <div class="space-y-6">
            <!-- Pending KRS Approvals -->
            <div id="antrean-krs" class="rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
                <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Antrean KRS Wali</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Pengajuan rencana studi mahasiswa.</p>
                    </div>

                    <x-dosen.status-badge tone="amber">
                        {{ count($pendingKrs) }} Menunggu
                    </x-dosen.status-badge>
                </div>

                <ul class="divide-y divide-slate-100">
                    @forelse ($pendingKrs as $krs)
                        <li class="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-slate-50/80">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $krs['nama'] }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    NIM {{ $krs['nim'] }} &bull; Sem {{ $krs['semester'] }} &bull; {{ $krs['total_sks'] }} SKS
                                </p>
                            </div>

                            <x-dosen.status-badge :tone="$krs['tone']">
                                {{ $krs['status'] }}
                            </x-dosen.status-badge>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-center text-sm text-slate-500">
                            Semua pengajuan KRS mahasiswa wali telah diproses.
                        </li>
                    @endforelse
                </ul>
            </div>

            <!-- Lecturer Info Summary -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
                <h2 class="text-base font-bold text-slate-900">Informasi Akademik</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-2.5">
                        <dt class="text-slate-500">NIDN</dt>
                        <dd class="font-medium text-slate-900">{{ $lecturer['nidn'] }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-2.5">
                        <dt class="text-slate-500">Jabatan</dt>
                        <dd class="font-medium text-slate-900">{{ $lecturer['jabatan'] }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-slate-500">Program Studi</dt>
                        <dd class="font-medium text-slate-900">{{ $lecturer['program_studi'] }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>
</x-dosen.layout>
