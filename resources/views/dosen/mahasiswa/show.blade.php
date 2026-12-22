<x-dosen.layout
    title="Detail Mahasiswa"
    subtitle="Informasi akademik mahasiswa pada kelas yang diampu."
    :lecturer="$lecturer"
    :academic-term="$academicTerm"
>
    <section class="space-y-5">
        <div class="rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
            <header class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <a
                    href="{{ route('dosen.mahasiswa.index', ['kode_mk' => $course->kode_mk, 'kelas_id' => $class->kelas_id]) }}"
                    class="text-sm font-medium text-blue-700 hover:text-blue-800"
                >
                    &larr; Kembali ke Daftar Mahasiswa
                </a>
                <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">{{ $student->nama }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $student->nim }}</p>
                    </div>
                    <x-dosen.status-badge :tone="$student->status_akademik === 'Aktif' ? 'emerald' : ($student->status_akademik === 'Lulus' ? 'blue' : 'amber')">
                        {{ $student->status_akademik }}
                    </x-dosen.status-badge>
                </div>
            </header>

            <dl class="grid gap-5 px-5 py-5 sm:grid-cols-2 lg:grid-cols-3 sm:px-6">
                <div>
                    <dt class="text-xs font-medium text-slate-500">NIM</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $student->nim }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-500">Program Studi</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $student->program_studi }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-500">Angkatan</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $student->angkatan }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-500">Semester Aktif</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $student->semester_aktif }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-500">Jatah SKS</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $student->jatah_sks }} SKS</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-500">Kelas Pengajaran</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">
                        {{ $class->kode_kelas }} &bull; {{ $class->nama_kelas }}
                    </dd>
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <dt class="text-xs font-medium text-slate-500">Mata Kuliah</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">
                        {{ $course->kode_mk }} &bull; {{ $course->nama_mk }}
                    </dd>
                </div>
            </dl>
        </div>

        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
            <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
                <h2 class="text-base font-bold text-slate-900">KRS Mata Kuliah Ini</h2>
                <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">
                    Status KRS yang terkait dengan jadwal mata kuliah dan kelas ini.
                </p>
            </div>

            <ul class="divide-y divide-slate-100">
                @forelse ($krsRecords as $krs)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 sm:px-6">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">
                                Tahun Ajaran {{ $krs->tahun_ajaran }} &bull; Semester {{ $krs->semester }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">{{ $krs->total_sks }} SKS pada KRS</p>
                        </div>
                        <x-dosen.status-badge :tone="$krs->status === 'disetujui' ? 'emerald' : ($krs->status === 'ditolak' ? 'rose' : 'amber')">
                            {{ ucfirst($krs->status) }}
                        </x-dosen.status-badge>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-slate-500 sm:px-6">
                        Belum ada catatan KRS untuk mata kuliah dan kelas ini.
                    </li>
                @endforelse
            </ul>
        </section>
    </section>
</x-dosen.layout>
