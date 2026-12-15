@extends('layouts.app')

@section('title', 'Profil Mahasiswa — SIAKAD')
@section('heading', 'Profil Mahasiswa')

@section('content')
    @php
        $formatIndeks = fn (?float $nilai) => $nilai === null ? '—' : number_format($nilai, 2, ',', '.');
    @endphp

    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
            <p class="text-secondary small mb-1">Profil Mahasiswa</p>
            <h1 class="h4 mb-3">{{ $mahasiswa->nama }}</h1>
            <dl class="row mb-0 g-3">
                <div class="col-6 col-lg-3">
                    <dt class="small text-secondary fw-normal">NIM</dt>
                    <dd class="fw-semibold mb-0">{{ $mahasiswa->nim }}</dd>
                </div>
                <div class="col-6 col-lg-3">
                    <dt class="small text-secondary fw-normal">Nama</dt>
                    <dd class="fw-semibold mb-0">{{ $mahasiswa->nama }}</dd>
                </div>
                <div class="col-6 col-lg-3">
                    <dt class="small text-secondary fw-normal">Program Studi</dt>
                    <dd class="fw-semibold mb-0">{{ $mahasiswa->program_studi }}</dd>
                </div>
                <div class="col-6 col-lg-3">
                    <dt class="small text-secondary fw-normal">Semester</dt>
                    <dd class="fw-semibold mb-0">Semester {{ $mahasiswa->semester_aktif }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 text-secondary small">
                        <i class="bi bi-journal-check"></i>
                        <span>Total SKS Diambil</span>
                    </div>
                    <div class="display-6 fw-semibold mt-2 mb-1">{{ $ringkasan['total_sks_diambil'] }} SKS</div>
                    <p class="text-secondary small mb-0">Jumlah SKS pada Kartu Rencana Studi yang sudah disetujui.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100 text-white" style="background:#0F294A;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 small text-white-50">
                        <i class="bi bi-award"></i>
                        <span>IPK Kumulatif</span>
                    </div>
                    <div class="display-6 fw-semibold mt-2 mb-1">{{ $formatIndeks($ringkasan['ipk'] ?? 0.0) }}</div>
                    <p class="small text-white-50 mb-0">
                        @if ($ringkasan['ipk'] === null)
                            Nilai belum tersedia. IPK terhitung setelah ada nilai mata kuliah.
                        @else
                            Dihitung dari {{ $ringkasan['jumlah_mk'] }} mata kuliah ({{ $ringkasan['total_sks_dinilai'] }} SKS).
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <h2 class="h5 mb-1">Ringkasan IPK</h2>
            <p class="text-secondary small mb-4">IPK = Σ (SKS × Bobot) / Σ SKS dari mata kuliah yang sudah dinilai.</p>

            <div class="row g-3 mb-4">
                <div class="col-sm-4">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="small text-secondary">SKS diperhitungkan</div>
                        <div class="fs-5 fw-semibold">{{ $ringkasan['total_sks_dinilai'] }} SKS</div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="small text-secondary">Jumlah mutu</div>
                        <div class="fs-5 fw-semibold">{{ number_format($ringkasan['total_mutu'], 2, ',', '.') }}</div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="small text-secondary">IPK</div>
                        <div class="fs-5 fw-semibold">{{ $formatIndeks($ringkasan['ipk'] ?? 0.0) }}</div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Semester</th>
                            <th>Tahun Ajaran</th>
                            <th>SKS Diambil</th>
                            <th>IPS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ringkasan['per_semester'] as $baris)
                            <tr>
                                <td>Semester {{ $baris['semester'] }}</td>
                                <td>{{ $baris['tahun_ajaran'] }}</td>
                                <td>{{ $baris['sks_diambil'] }} SKS</td>
                                <td>
                                    @if ($baris['ips'] === null)
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Belum ada nilai</span>
                                    @else
                                        {{ $formatIndeks($baris['ips']) }}
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-4">Belum ada KRS yang disetujui.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
