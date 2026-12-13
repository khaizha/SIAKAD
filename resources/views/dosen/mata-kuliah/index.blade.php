<x-dosen.layout
    title="Mata Kuliah"
    subtitle="Mata kuliah dan kelas yang diampu."
    :lecturer="$lecturer"
    :academic-term="$academicTerm"
>
    <section class="space-y-5" aria-label="Daftar Mata Kuliah">
        @forelse ($courses as $course)
            <article class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
                <header class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 px-5 py-5 sm:px-6">
                    <div>
                        <p class="text-xs font-semibold tracking-wide text-blue-700 uppercase">{{ $course['kode_mk'] }}</p>
                        <h2 class="mt-1 text-lg font-bold text-slate-900">{{ $course['nama_mk'] }}</h2>
                    </div>

                    <x-dosen.status-badge tone="blue">
                        {{ $course['jumlah_kelas'] }} Kelas Diampu
                    </x-dosen.status-badge>
                </header>

                <div class="grid gap-4 border-b border-slate-100 px-5 py-4 sm:grid-cols-3 sm:px-6">
                    <div>
                        <p class="text-xs font-medium text-slate-500">SKS</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ $course['sks'] }} SKS</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Semester Mata Kuliah</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">Semester {{ $course['semester'] }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Jumlah Kelas</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ $course['jumlah_kelas'] }} kelas</p>
                    </div>
                </div>

                <div class="px-5 py-5 sm:px-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h3 class="text-sm font-bold text-slate-900">Kelas dan Jadwal</h3>
                        <a
                            href="{{ route('dosen.mata-kuliah.show', ['kodeMk' => $course['kode_mk']]) }}"
                            class="text-sm font-semibold text-blue-700 hover:text-blue-800"
                        >
                            Detail Mata Kuliah
                        </a>
                    </div>

                    <div class="mt-3 grid gap-3 lg:grid-cols-2">
                        @forelse ($course['kelas'] as $class)
                            <article class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                                <h4 class="text-sm font-semibold text-slate-900">
                                    {{ $class['kode_kelas'] }} &bull; {{ $class['nama_kelas'] }}
                                </h4>

                                <ul class="mt-3 space-y-2">
                                    @forelse ($class['jadwals'] as $schedule)
                                        <li class="text-xs leading-5 text-slate-600">
                                            <span class="font-semibold text-slate-700">{{ $schedule['tahun_ajaran'] }}</span>
                                            <span>&bull; {{ $schedule['hari'] }}, {{ $schedule['jam_mulai'] }} - {{ $schedule['jam_selesai'] }}</span>
                                            <span>&bull; {{ $schedule['ruangan'] }}</span>
                                        </li>
                                    @empty
                                        <li class="text-xs text-slate-500">Belum ada jadwal untuk kelas ini.</li>
                                    @endforelse
                                </ul>
                            </article>
                        @empty
                            <p class="rounded-xl bg-slate-50 px-4 py-5 text-sm text-slate-500">
                                Belum ada kelas yang terkait dengan mata kuliah ini.
                            </p>
                        @endforelse
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                <h2 class="text-base font-semibold text-slate-900">Belum ada mata kuliah yang diampu</h2>
                <p class="mt-2 text-sm text-slate-500">
                    Mata kuliah dan kelas akan muncul setelah jadwal mengajar dosen terdaftar.
                </p>
            </div>
        @endforelse
    </section>
</x-dosen.layout>
