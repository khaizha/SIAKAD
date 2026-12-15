<x-dosen.layout
    title="Mahasiswa Bimbingan"
    subtitle="Daftar mahasiswa yang berada dalam bimbingan akademik Anda."
    :lecturer="$lecturer"
    :academic-term="$academicTerm"
>
    <section class="space-y-5">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs sm:p-6">
            <form method="GET" action="{{ route('dosen.mahasiswa-bimbingan.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="flex flex-1 flex-col gap-1.5">
                    <label for="search" class="text-sm font-medium text-slate-700">Cari Mahasiswa Bimbingan</label>
                    <input
                        id="search"
                        name="search"
                        type="search"
                        value="{{ $searchTerm }}"
                        placeholder="Masukkan NIM atau nama"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 shadow-2xs outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 sm:max-w-xl"
                    >
                </div>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40"
                >
                    Cari Mahasiswa
                </button>
            </form>
        </div>

        @if ($students->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                <h2 class="text-base font-semibold text-slate-900">
                    {{ $searchTerm !== '' ? 'Mahasiswa tidak ditemukan' : 'Belum ada mahasiswa bimbingan' }}
                </h2>
                <p class="mt-2 text-sm text-slate-500">
                    {{ $searchTerm !== '' ? 'Coba gunakan NIM atau nama yang berbeda.' : 'Mahasiswa yang ditetapkan kepada Anda sebagai dosen wali akan muncul di sini.' }}
                </p>
            </div>
        @else
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4 sm:px-6">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Daftar Mahasiswa Bimbingan</h2>
                        <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">
                            {{ $students->total() }} mahasiswa dalam bimbingan Anda.
                        </p>
                    </div>
                    <x-dosen.status-badge tone="blue">
                        {{ $students->total() }} Mahasiswa
                    </x-dosen.status-badge>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1050px] text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 sm:px-6">NIM</th>
                                <th scope="col" class="px-4 py-3.5">Nama Mahasiswa</th>
                                <th scope="col" class="px-4 py-3.5">Program Studi</th>
                                <th scope="col" class="px-4 py-3.5">Angkatan</th>
                                <th scope="col" class="px-4 py-3.5">Semester Aktif</th>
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
                                    <td class="px-4 py-4 text-slate-600">{{ $student->semester_aktif }}</td>
                                    <td class="px-4 py-4">
                                        <x-dosen.status-badge
                                            :tone="$student->status_akademik === 'Aktif' ? 'emerald' : ($student->status_akademik === 'Lulus' ? 'blue' : 'amber')"
                                        >
                                            {{ $student->status_akademik }}
                                        </x-dosen.status-badge>
                                    </td>
                                    <td class="px-5 py-4 text-right sm:px-6">
                                        <a
                                            href="{{ route('dosen.mahasiswa-bimbingan.show', ['nim' => $student->nim]) }}"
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
