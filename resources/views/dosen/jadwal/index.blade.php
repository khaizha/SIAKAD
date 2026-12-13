<x-dosen.layout
    title="Jadwal Mengajar"
    subtitle="Daftar jadwal perkuliahan yang diampu."
    :lecturer="$lecturer"
    :academic-term="$academicTerm"
>
    <section class="rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 px-5 py-4 sm:px-6">
            <div>
                <h2 class="text-base font-bold text-slate-900">Jadwal Mengajar</h2>
                <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">
                    Jadwal ditampilkan berdasarkan tahun ajaran yang dipilih.
                </p>
            </div>

            <x-dosen.status-badge tone="blue">
                {{ count($schedules) }} Jadwal
            </x-dosen.status-badge>
        </div>

        <form
            method="GET"
            action="{{ route('dosen.jadwal.index') }}"
            class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-end sm:px-6"
        >
            <div class="flex flex-1 flex-col gap-1.5">
                <label for="tahun_ajaran" class="text-sm font-medium text-slate-700">Tahun Ajaran</label>
                <select
                    id="tahun_ajaran"
                    name="tahun_ajaran"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 shadow-2xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 sm:max-w-xs"
                >
                    <option value="" @selected($selectedAcademicYear === null)>Semua Tahun Ajaran</option>
                    @foreach ($academicYears as $academicYear)
                        <option value="{{ $academicYear }}" @selected($selectedAcademicYear === $academicYear)>
                            {{ $academicYear }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40"
                >
                    Terapkan
                </button>
                <a
                    href="{{ route('dosen.jadwal.index', ['tahun_ajaran' => '']) }}"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                >
                    Reset
                </a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 sm:px-6">Mata Kuliah</th>
                        <th scope="col" class="px-4 py-3.5">Kelas</th>
                        <th scope="col" class="px-4 py-3.5">Hari</th>
                        <th scope="col" class="px-4 py-3.5">Waktu</th>
                        <th scope="col" class="px-4 py-3.5">Ruangan</th>
                        <th scope="col" class="px-5 py-3.5 sm:px-6">Tahun Ajaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($schedules as $schedule)
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="px-5 py-4 sm:px-6">
                                <p class="font-semibold text-slate-900">{{ $schedule['nama_mk'] }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ $schedule['kode_mk'] }} &bull; {{ $schedule['sks'] }} SKS
                                </p>
                            </td>
                            <td class="px-4 py-4 font-medium text-slate-700">{{ $schedule['kelas'] }}</td>
                            <td class="px-4 py-4 text-slate-700">{{ $schedule['hari'] }}</td>
                            <td class="px-4 py-4 whitespace-nowrap text-slate-600">
                                {{ $schedule['jam_mulai'] }} - {{ $schedule['jam_selesai'] }}
                            </td>
                            <td class="px-4 py-4">
                                <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                    {{ $schedule['ruangan'] }}
                                </span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-slate-600 sm:px-6">
                                {{ $schedule['tahun_ajaran'] }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                Belum ada jadwal mengajar untuk tahun ajaran yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-dosen.layout>
