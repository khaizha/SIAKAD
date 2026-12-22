<x-dosen.layout
    title="Mahasiswa per Kelas"
    subtitle="Daftar mahasiswa pada kelas yang Anda ampu."
    :lecturer="$lecturer"
    :academic-term="$academicTerm"
>
    <section class="space-y-5">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs sm:p-6">
            <form method="GET" action="{{ route('dosen.mahasiswa.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="flex flex-1 flex-col gap-1.5">
                    <label for="kode_mk" class="text-sm font-medium text-slate-700">Mata Kuliah yang Diampu</label>
                    <select
                        id="kode_mk"
                        name="kode_mk"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 shadow-2xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 sm:max-w-xl"
                    >
                        <option value="">Pilih mata kuliah</option>
                        @foreach ($courses as $courseOption)
                            <option value="{{ $courseOption->kode_mk }}" @selected($selectedCourseCode === $courseOption->kode_mk)>
                                {{ $courseOption->kode_mk }} &bull; {{ $courseOption->nama_mk }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40"
                >
                    Tampilkan Kelas
                </button>
            </form>
        </div>

        @if ($selectedCourseCode !== null)
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs sm:p-6">
                <form method="GET" action="{{ route('dosen.mahasiswa.index') }}" class="grid gap-4 lg:grid-cols-[minmax(16rem,1fr)_minmax(16rem,1fr)_auto] lg:items-end">
                    <input type="hidden" name="kode_mk" value="{{ $selectedCourseCode }}">

                    <div class="flex flex-col gap-1.5">
                        <label for="kelas_id" class="text-sm font-medium text-slate-700">Kelas yang Diampu</label>
                        <select
                            id="kelas_id"
                            name="kelas_id"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 shadow-2xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                        >
                            <option value="">Pilih kelas</option>
                            @foreach ($classes as $classOption)
                                <option value="{{ $classOption->kelas_id }}" @selected($selectedClassId === (int) $classOption->kelas_id)>
                                    {{ $classOption->kode_kelas }} &bull; {{ $classOption->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="search" class="text-sm font-medium text-slate-700">Cari Mahasiswa</label>
                        <input
                            id="search"
                            name="search"
                            type="search"
                            value="{{ $searchTerm }}"
                            placeholder="Masukkan NIM atau nama"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 shadow-2xs outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                        >
                    </div>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40"
                    >
                        Tampilkan Mahasiswa
                    </button>
                </form>
            </div>
        @endif

        @if ($selectedCourseCode === null)
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                <h2 class="text-base font-semibold text-slate-900">Pilih mata kuliah</h2>
                <p class="mt-2 text-sm text-slate-500">
                    Pilih mata kuliah yang Anda ampu untuk melihat kelas dan daftar mahasiswanya.
                </p>
            </div>
        @elseif ($classes->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                <h2 class="text-base font-semibold text-slate-900">Belum ada kelas untuk mata kuliah ini</h2>
                <p class="mt-2 text-sm text-slate-500">
                    Kelas akan tampil setelah jadwal mengajar mata kuliah ini terdaftar.
                </p>
            </div>
        @elseif ($selectedClassId === null)
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                <h2 class="text-base font-semibold text-slate-900">Pilih kelas</h2>
                <p class="mt-2 text-sm text-slate-500">
                    Pilih salah satu kelas yang tercantum untuk menampilkan mahasiswanya.
                </p>
            </div>
        @elseif ($students->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                <h2 class="text-base font-semibold text-slate-900">
                    {{ $searchTerm !== '' ? 'Mahasiswa tidak ditemukan' : 'Belum ada mahasiswa di kelas ini' }}
                </h2>
                <p class="mt-2 text-sm text-slate-500">
                    {{ $searchTerm !== '' ? 'Coba gunakan NIM atau nama yang berbeda.' : 'Daftar mahasiswa akan muncul setelah mahasiswa terdaftar pada kelas ini.' }}
                </p>
            </div>
        @else
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4 sm:px-6">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Daftar Mahasiswa</h2>
                        <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">
                            {{ $students->total() }} mahasiswa pada kelas yang dipilih.
                        </p>
                    </div>
                    <x-dosen.status-badge tone="blue">
                        {{ $students->total() }} Mahasiswa
                    </x-dosen.status-badge>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 sm:px-6">NIM</th>
                                <th scope="col" class="px-4 py-3.5">Nama Mahasiswa</th>
                                <th scope="col" class="px-4 py-3.5">Program Studi</th>
                                <th scope="col" class="px-4 py-3.5">Angkatan</th>
                                <th scope="col" class="px-4 py-3.5">Status Akademik</th>
                                <th scope="col" class="px-5 py-3.5 text-right sm:px-6">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($students as $student)
                                <tr class="transition-colors hover:bg-slate-50/80">
                                    <td class="px-5 py-4 font-medium text-slate-700 sm:px-6">{{ $student->nim }}</td>
                                    <td class="px-4 py-4 font-semibold text-slate-900">{{ $student->nama }}</td>
                                    <td class="px-4 py-4 text-slate-600">{{ $student->program_studi }}</td>
                                    <td class="px-4 py-4 text-slate-600">{{ $student->angkatan }}</td>
                                    <td class="px-4 py-4">
                                        <x-dosen.status-badge
                                            :tone="$student->status_akademik === 'Aktif' ? 'emerald' : ($student->status_akademik === 'Lulus' ? 'blue' : 'amber')"
                                        >
                                            {{ $student->status_akademik }}
                                        </x-dosen.status-badge>
                                    </td>
                                    <td class="px-5 py-4 text-right sm:px-6">
                                        <a
                                            href="{{ route('dosen.mahasiswa.show', ['nim' => $student->nim, 'kode_mk' => $selectedCourseCode, 'kelas_id' => $selectedClassId]) }}"
                                            class="font-semibold text-blue-700 hover:text-blue-800"
                                        >
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $students->links() }}
                </div>
            </section>
        @endif
    </section>
</x-dosen.layout>
