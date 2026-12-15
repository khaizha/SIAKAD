@extends('layouts.app')

@section('title', 'Rincian Nilai Mata Kuliah — SIAKAD')

@section('content')
    @php
        $formatAngka = fn (?float $nilai) => $nilai === null ? '—' : number_format($nilai, 2, ',', '.');
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="mb-1 text-uppercase small fw-semibold text-secondary">Modul Mahasiswa</p>
            <h1 class="h2 mb-1 fw-bold">Rincian Nilai Mata Kuliah</h1>
            <p class="text-secondary mb-0">
                Komponen Nilai Tugas (10%), UTS (30%), UAS (60%), Nilai Akhir, Nilai Huruf, dan Bobot.
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 d-print-none">
            @if (count($daftarSemester) > 0)
                <form method="GET" action="{{ route('mahasiswa.nilai.index') }}" class="d-flex align-items-center gap-2">
                    <label for="filter-semester-nilai" class="small text-secondary mb-0">Semester:</label>
                    <select
                        id="filter-semester-nilai"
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

                <a href="{{ route('mahasiswa.khs.index', $semesterDipilih ? ['semester' => $semesterDipilih] : []) }}" class="btn btn-primary btn-sm" style="background-color: #0F294A; border-color: #0F294A;">
                    <i class="bi bi-file-earmark-text me-1"></i>Buka KHS
                </a>
            @endif
        </div>
    </div>

    @if (count($semesterDitampilkan) === 0)
        <div class="card border-0 shadow-sm rounded-3 bg-white">
            <div class="card-body p-4 p-md-5 text-center">
                <h2 class="h5 fw-semibold mb-2">Belum Ada Data Nilai</h2>
                <p class="text-secondary mb-3">Rincian nilai akan muncul setelah KRS disetujui dan nilai diinput oleh dosen pengampu.</p>
                <a href="{{ route('mahasiswa.krs.index') }}" class="btn btn-primary px-4" style="background-color: #0F294A; border-color: #0F294A;">
                    Lihat Halaman KRS
                </a>
            </div>
        </div>
    @else
        <div class="alert alert-light border shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div class="small text-secondary">
                <strong>Skala Konversi PRD:</strong>
                A (&ge;80 = 4,00) &middot; A- (&ge;75 = 3,75) &middot; B+ (&ge;70 = 3,50) &middot; B (&ge;65 = 3,00) &middot; C (&ge;55 = 2,00) &middot; D (&ge;40 = 1,00) &middot; E (&lt;40 = 0,00)
            </div>
            <div class="fw-semibold" style="color: #0F294A;">
                IPK Kumulatif: {{ $formatAngka($rekap['ipk'] ?? 0.0) }}
            </div>
        </div>

        @include('mahasiswa.partials.hasil-studi-table', [
            'semesterDitampilkan' => $semesterDitampilkan,
            'tampilkanKomponen' => true,
        ])
    @endif
@endsection
