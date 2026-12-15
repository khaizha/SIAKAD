@extends('layouts.app')

@section('title', 'Kartu Hasil Studi (KHS) & IPK — SIAKAD')

@push('styles')
    <style>
        @media print {
            body {
                background: #fff !important;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #dee2e6 !important;
                break-inside: avoid;
            }

            .khs-ipk-card {
                background: #fff !important;
                color: #212529 !important;
            }

            .khs-ipk-card .text-white-50 {
                color: #6c757d !important;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $formatAngka = fn (?float $nilai) => $nilai === null ? '—' : number_format($nilai, 2, ',', '.');
        $blokAktif = $semesterDipilih !== null ? ($semesterDitampilkan[0] ?? null) : $semesterTerakhir;
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="mb-1 text-uppercase small fw-semibold text-secondary">Modul Mahasiswa</p>
            <h1 class="h2 mb-1 fw-bold">Kartu Hasil Studi (KHS) &amp; IPK</h1>
            <p class="text-secondary mb-0">
                {{ $mahasiswa->nama }} &middot; NIM {{ $mahasiswa->nim }} &middot; {{ $mahasiswa->program_studi }}
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 d-print-none">
            @if (count($daftarSemester) > 0)
                <form method="GET" action="{{ route('mahasiswa.khs.index') }}" class="d-flex align-items-center gap-2">
                    <label for="filter-semester" class="small text-secondary mb-0">Semester:</label>
                    <select
                        id="filter-semester"
                        name="semester"
                        class="form-select form-select-sm"
                        style="width: auto;"
                        onchange="this.form.submit()"
                    >
                        <option value="">Semua Semester</option>
                        @foreach ($daftarSemester as $sem)
                            <option value="{{ $sem }}" @selected($semesterDipilih === $sem)>
                                Semester {{ $sem }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>Cetak KHS
                </button>
            @endif
        </div>
    </div>

    @if (count($semesterDitampilkan) === 0)
        <div class="card border-0 shadow-sm rounded-3 bg-white">
            <div class="card-body p-4 p-md-5 text-center">
                <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 3.5rem; height: 3.5rem; background-color: #e8eef5; color: #0F294A;">
                    <i class="bi bi-file-earmark-bar-graph fs-4"></i>
                </div>
                <h2 class="h5 fw-semibold mb-2">Kartu Hasil Studi Belum Tersedia</h2>
                <p class="text-secondary mx-auto mb-4" style="max-width: 34rem;">
                    KHS dan perhitungan IPS/IPK akan tampil setelah Anda memiliki KRS yang disetujui Dosen Wali dan nilai mata kuliah mulai diinput.
                </p>
                <a href="{{ route('mahasiswa.krs.index') }}" class="btn btn-primary px-4 d-print-none" style="background-color: #0F294A; border-color: #0F294A;">
                    <i class="bi bi-journal-text me-1"></i>Buka Halaman KRS
                </a>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="small text-secondary">NIM</div>
                        <div class="fw-semibold">{{ $mahasiswa->nim }}</div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="small text-secondary">Nama Mahasiswa</div>
                        <div class="fw-semibold">{{ $mahasiswa->nama }}</div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="small text-secondary">Program Studi</div>
                        <div class="fw-semibold">{{ $mahasiswa->program_studi }}</div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="small text-secondary">Kelas / Angkatan</div>
                        <div class="fw-semibold">
                            {{ $mahasiswa->kelas?->kode_kelas ?? '-' }} ({{ $mahasiswa->angkatan }})
                        </div>
                    </div>
                    <div class="col-12 col-md-8 col-lg-3">
                        <div class="small text-secondary">Dosen Wali</div>
                        <div class="fw-semibold">{{ $mahasiswa->dosenWali?->nama ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3 bg-white h-100 khs-ipk-card text-white" style="background-color: #0F294A !important;">
                    <div class="card-body p-4">
                        <div class="small text-white-50 mb-1">IPK Kumulatif</div>
                        <div class="display-6 fw-semibold">{{ $formatAngka($rekap['ipk']) }}</div>
                        <div class="small text-white-50 mt-1">
                            @if ($rekap['ipk'] === null)
                                Belum ada mata kuliah yang dinilai.
                            @else
                                Dari {{ $rekap['jumlah_mk'] }} mata kuliah ({{ $rekap['total_sks_dinilai'] }} SKS dinilai).
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                    <div class="card-body p-4">
                        <div class="small text-secondary mb-1">
                            IPS {{ $blokAktif ? 'Semester '.$blokAktif['semester'] : 'Terakhir' }}
                        </div>
                        <div class="display-6 fw-semibold">{{ $formatAngka($blokAktif['ips'] ?? null) }}</div>
                        <div class="small text-secondary mt-1">
                            @if ($blokAktif && $blokAktif['ips'] !== null)
                                Total mutu {{ $formatAngka($blokAktif['total_mutu']) }} dari {{ $blokAktif['sks_dinilai'] }} SKS dinilai.
                            @else
                                Belum ada nilai pada semester ini.
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                    <div class="card-body p-4">
                        <div class="small text-secondary mb-1">Akumulasi SKS Lulus &amp; Mutu</div>
                        <div class="display-6 fw-semibold">{{ $rekap['total_sks_lulus'] }} <span class="fs-5 fw-normal text-secondary">/ {{ $rekap['total_sks_diambil'] }} SKS</span></div>
                        <div class="small text-secondary mt-1">
                            Total mutu kumulatif: <strong>{{ $formatAngka($rekap['total_mutu']) }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('mahasiswa.partials.hasil-studi-table', [
            'semesterDitampilkan' => $semesterDitampilkan,
            'tampilkanKomponen' => false,
        ])

        <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 mb-1 fw-semibold">Rekapitulasi Indeks Prestasi Kumulatif (IPK)</h2>
                        <p class="text-secondary small mb-0">
                            Rumus otomatis: IPS = &Sigma;(SKS &times; Bobot) / &Sigma; SKS semester &middot; IPK = &Sigma;(SKS &times; Bobot) seluruh semester / &Sigma; SKS dinilai.
                        </p>
                    </div>
                    <a href="{{ route('mahasiswa.nilai.index', $semesterDipilih ? ['semester' => $semesterDipilih] : []) }}" class="btn btn-sm btn-outline-secondary d-print-none">
                        <i class="bi bi-list-check me-1"></i>Lihat Rincian Tugas/UTS/UAS
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Semester</th>
                                <th>Tahun Ajaran</th>
                                <th class="text-center">SKS Diambil</th>
                                <th class="text-center">SKS Dinilai</th>
                                <th class="text-center">SKS Lulus</th>
                                <th class="text-end">Total Mutu</th>
                                <th class="text-end">IPS</th>
                                <th class="text-end">IPK Kumulatif</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rekap['per_semester'] as $baris)
                                <tr>
                                    <td class="fw-medium">Semester {{ $baris['semester'] }}</td>
                                    <td>{{ $baris['tahun_ajaran'] }}</td>
                                    <td class="text-center">{{ $baris['sks_diambil'] }} SKS</td>
                                    <td class="text-center">{{ $baris['sks_dinilai'] }} SKS</td>
                                    <td class="text-center">{{ $baris['sks_lulus'] }} SKS</td>
                                    <td class="text-end">{{ $formatAngka($baris['total_mutu']) }}</td>
                                    <td class="text-end fw-semibold">
                                        {{ $baris['ips'] === null ? 'Belum ada nilai' : $formatAngka($baris['ips']) }}
                                    </td>
                                    <td class="text-end fw-semibold" style="color: #0F294A;">
                                        {{ $baris['ipk_kumulatif'] === null ? '—' : $formatAngka($baris['ipk_kumulatif']) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="2">Kumulatif Lintas Semester</th>
                                <th class="text-center">{{ $rekap['total_sks_diambil'] }} SKS</th>
                                <th class="text-center">{{ $rekap['total_sks_dinilai'] }} SKS</th>
                                <th class="text-center">{{ $rekap['total_sks_lulus'] }} SKS</th>
                                <th class="text-end">{{ $formatAngka($rekap['total_mutu']) }}</th>
                                <th class="text-end">—</th>
                                <th class="text-end" style="color: #0F294A;">
                                    IPK: {{ $formatAngka($rekap['ipk']) }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3 bg-white">
            <div class="card-body p-4">
                <h2 class="h6 fw-semibold mb-2">Keterangan Konversi Nilai Huruf &amp; Bobot Mutu</h2>
                <div class="d-flex flex-wrap gap-2 small">
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">A (&ge;80) = 4,00</span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">A- (&ge;75) = 3,75</span>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">B+ (&ge;70) = 3,50</span>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">B (&ge;65) = 3,00</span>
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">C (&ge;55) = 2,00</span>
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">D (&ge;40) = 1,00</span>
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">E (&lt;40) = 0,00</span>
                </div>
            </div>
        </div>
    @endif
@endsection
