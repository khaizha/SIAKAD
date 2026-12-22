<x-dosen.layout
    title="Detail Mata Kuliah"
    subtitle="Rincian kelas dan jadwal mata kuliah."
    :lecturer="$lecturer"
    :academic-term="$academicTerm"
>
    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
        <header class="border-b border-slate-100 px-5 py-5 sm:px-6">
            <a
                href="{{ route('dosen.mata-kuliah.index') }}"
                class="text-sm font-medium text-blue-700 hover:text-blue-800"
            >
                &larr; Kembali ke Mata Kuliah
            </a>
            <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold tracking-wide text-blue-700 uppercase">{{ $course['kode_mk'] }}</p>
                    <h2 class="mt-1 text-xl font-bold text-slate-900">{{ $course['nama_mk'] }}</h2>
                </div>
                <x-dosen.status-badge tone="blue">
                    {{ $course['jumlah_kelas'] }} Kelas Diampu
                </x-dosen.status-badge>
            </div>
        </header>

        <dl class="grid gap-4 border-b border-slate-100 px-5 py-5 sm:grid-cols-3 sm:px-6">
            <div>
                <dt class="text-xs font-medium text-slate-500">Kode Mata Kuliah</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $course['kode_mk'] }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-slate-500">SKS</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $course['sks'] }} SKS</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-slate-500">Semester Mata Kuliah</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">Semester {{ $course['semester'] }}</dd>
            </div>
        </dl>

        <div class="px-5 py-5 sm:px-6">
            <h3 class="text-base font-bold text-slate-900">Kelas dan Jadwal</h3>
            <div class="mt-4 grid gap-4 lg:grid-cols-2">
                @forelse ($course['kelas'] as $class)
                    <article class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                        <h4 class="text-sm font-semibold text-slate-900">
                            {{ $class['kode_kelas'] }} &bull; {{ $class['nama_kelas'] }}
                        </h4>
                        <ul class="mt-3 space-y-2">
                            @forelse ($class['jadwals'] as $schedule)
                                <li class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700">
                                    <p class="font-semibold text-slate-900">{{ $schedule['tahun_ajaran'] }}</p>
                                    <p class="mt-1 text-xs text-slate-600">
                                        {{ $schedule['hari'] }}, {{ $schedule['jam_mulai'] }} - {{ $schedule['jam_selesai'] }}
                                        &bull; {{ $schedule['ruangan'] }}
                                    </p>
                                </li>
                            @empty
                                <li class="text-sm text-slate-500">Belum ada jadwal untuk kelas ini.</li>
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
    </section>
</x-dosen.layout>
