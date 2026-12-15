@php
    $formatAngka = fn (?float $nilai) => $nilai === null ? '—' : number_format($nilai, 2, ',', '.');
    $tampilkanKomponen = $tampilkanKomponen ?? false;

    $badgeHuruf = function (?string $huruf): string {
        return match ($huruf) {
            'A', 'A-' => 'bg-success-subtle text-success border border-success-subtle',
            'B+', 'B' => 'bg-primary-subtle text-primary border border-primary-subtle',
            'C' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            'D', 'E' => 'bg-danger-subtle text-danger border border-danger-subtle',
            default => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
        };
    };
@endphp

@foreach ($semesterDitampilkan as $blok)
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="h5 mb-1 fw-semibold">
                        Semester {{ $blok['semester'] }}
                        <span class="text-secondary fw-normal">({{ $blok['tahun_ajaran'] }})</span>
                    </h2>
                    <p class="text-secondary small mb-0">
                        SKS diambil: {{ $blok['sks_diambil'] }} SKS &middot;
                        SKS sudah dinilai: {{ $blok['sks_dinilai'] }} SKS
                        @if ($blok['sks_dinilai'] > 0)
                            &middot; SKS lulus: {{ $blok['sks_lulus'] }} SKS
                        @endif
                    </p>
                </div>

                <div class="text-md-end">
                    <div class="small text-secondary">IPS Semester {{ $blok['semester'] }}</div>
                    <div class="fs-4 fw-bold" style="color: #0F294A;">
                        {{ $blok['ips'] === null ? 'Belum ada nilai' : $formatAngka($blok['ips']) }}
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 3rem;">No</th>
                            <th>Kode MK</th>
                            <th>Mata Kuliah</th>
                            <th class="text-center">SKS</th>
                            @if ($tampilkanKomponen)
                                <th class="text-end">Tugas (10%)</th>
                                <th class="text-end">UTS (30%)</th>
                                <th class="text-end">UAS (60%)</th>
                            @endif
                            <th class="text-end">Nilai Akhir</th>
                            <th class="text-center">Nilai Huruf</th>
                            <th class="text-end">Bobot</th>
                            <th class="text-end">Mutu (SKS &times; Bobot)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($blok['items'] as $item)
                            <tr>
                                <td class="text-center text-secondary">{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $item['kode_mk'] }}</td>
                                <td>
                                    <div class="fw-medium">{{ $item['nama_mk'] }}</div>
                                    <div class="small text-secondary">{{ $item['kategori'] }} &middot; {{ $item['dosen'] }}</div>
                                </td>
                                <td class="text-center">{{ $item['sks'] }}</td>
                                @if ($tampilkanKomponen)
                                    <td class="text-end">{{ $formatAngka($item['nilai_tugas']) }}</td>
                                    <td class="text-end">{{ $formatAngka($item['nilai_uts']) }}</td>
                                    <td class="text-end">{{ $formatAngka($item['nilai_uas']) }}</td>
                                @endif
                                <td class="text-end">{{ $formatAngka($item['nilai_akhir']) }}</td>
                                <td class="text-center">
                                    @if ($item['sudah_dinilai'] && $item['nilai_huruf'])
                                        <span class="badge px-2 py-1 {{ $badgeHuruf($item['nilai_huruf']) }}">
                                            {{ $item['nilai_huruf'] }}
                                        </span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                            Belum Dinilai
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end">{{ $formatAngka($item['bobot']) }}</td>
                                <td class="text-end fw-semibold">{{ $formatAngka($item['mutu']) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $tampilkanKomponen ? 11 : 8 }}" class="text-center text-secondary py-4">
                                    Belum ada mata kuliah pada semester ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if (count($blok['items']) > 0)
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3">Total Semester {{ $blok['semester'] }}</th>
                                <th class="text-center">{{ $blok['sks_diambil'] }}</th>
                                @if ($tampilkanKomponen)
                                    <th colspan="3"></th>
                                @endif
                                <th colspan="2" class="text-end">
                                    IPS: {{ $blok['ips'] === null ? '—' : $formatAngka($blok['ips']) }}
                                </th>
                                <th class="text-end text-secondary small">SKS Dinilai: {{ $blok['sks_dinilai'] }}</th>
                                <th class="text-end">{{ $formatAngka($blok['total_mutu']) }}</th>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
@endforeach
