@extends('layouts.app')

@section('title', 'Jadwal Kuliah — SIAKAD')

@section('content')
    @php
        $statusLabel = match ($krsTerbaru?->status) {
            'disetujui' => ['bg-success-subtle text-success border border-success-subtle', 'Disetujui'],
            'menunggu' => ['bg-warning-subtle text-warning-emphasis border border-warning-subtle', 'Pending / Menunggu Persetujuan'],
            'ditolak' => ['bg-danger-subtle text-danger border border-danger-subtle', 'Ditolak'],
            'draft' => ['bg-secondary-subtle text-secondary border border-secondary-subtle', 'Draft (Belum Diajukan)'],
            default => ['bg-secondary-subtle text-secondary border border-secondary-subtle', 'Belum Mengisi KRS'],
        };
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="mb-1 text-uppercase small fw-semibold text-secondary">Modul Mahasiswa</p>
            <h1 class="h2 mb-1 fw-bold">Jadwal Kuliah Mingguan</h1>
            <p class="text-secondary mb-0">
                Semester {{ $mahasiswa->semester_aktif }}
                @if ($krsDisetujui)
                    &middot; Tahun Ajaran {{ $krsDisetujui->tahun_ajaran }}
                @elseif ($krsTerbaru)
                    &middot; Tahun Ajaran {{ $krsTerbaru->tahun_ajaran }}
                @endif
                @if ($mahasiswa->kelas)
                    &middot; Kelas {{ $mahasiswa->kelas->kode_kelas }}
                @endif
            </p>
        </div>

        <span class="badge px-3 py-2 fs-6 fw-medium {{ $statusLabel[0] }}">
            Status KRS: {{ $statusLabel[1] }}
        </span>
    </div>

    @if ($krsDisetujui === null)
        <div class="card border-0 shadow-sm rounded-3 bg-white">
            <div class="card-body p-4 p-md-5 text-center">
                <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 3.5rem; height: 3.5rem; background-color: #e8eef5; color: #0F294A;">
                    <i class="bi bi-calendar2-week fs-4"></i>
                </div>
                <h2 class="h5 fw-semibold mb-2">Jadwal Kuliah Belum Tersedia</h2>
                <p class="text-secondary mx-auto mb-4" style="max-width: 34rem;">
                    Jadwal kuliah mingguan hanya ditampilkan untuk mata kuliah pada KRS semester berjalan yang sudah <strong>disetujui oleh Dosen Wali</strong>.
                    @if ($krsTerbaru?->status === 'menunggu')
                        Saat ini KRS Anda masih berstatus <strong>Pending / Menunggu Persetujuan</strong>.
                    @elseif ($krsTerbaru?->status === 'ditolak')
                        Saat ini KRS Anda berstatus <strong>Ditolak</strong>. Silakan perbaiki KRS Anda dan ajukan ulang.
                    @elseif ($krsTerbaru?->status === 'draft')
                        Saat ini KRS Anda masih berstatus <strong>Draft</strong> dan belum diajukan.
                    @else
                        Anda belum mengisi KRS untuk semester {{ $mahasiswa->semester_aktif }}.
                    @endif
                </p>
                <a href="{{ route('mahasiswa.krs.index') }}" class="btn btn-primary px-4" style="background-color: #0F294A; border-color: #0F294A;">
                    <i class="bi bi-journal-text me-1"></i>Lihat Halaman KRS
                </a>
            </div>
        </div>
    @else
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                    <div class="card-body p-4">
                        <div class="small text-secondary mb-1">Total Mata Kuliah</div>
                        <div class="display-6 fw-semibold">{{ $daftarJadwal->count() }} MK</div>
                        <div class="small text-secondary mt-1">Sesuai KRS semester {{ $mahasiswa->semester_aktif }} yang disetujui.</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                    <div class="card-body p-4">
                        <div class="small text-secondary mb-1">Total SKS Terjadwal</div>
                        <div class="display-6 fw-semibold">{{ $totalSks }} SKS</div>
                        <div class="small text-secondary mt-1">
                            Diverifikasi
                            {{ $krsDisetujui->verified_at ? $krsDisetujui->verified_at->translatedFormat('d M Y') : 'Dosen Wali' }}.
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3 bg-white h-100 text-white" style="background-color: #0F294A !important;">
                    <div class="card-body p-4">
                        <div class="small text-white-50 mb-1">Hari Aktif Kuliah</div>
                        <div class="display-6 fw-semibold">{{ $jumlahHariAktif }} Hari</div>
                        <div class="small text-white-50 mt-1">
                            @if ($hariIni && $jadwalPerHari->get($hariIni)?->isNotEmpty())
                                Hari ini ({{ $hariIni }}) ada {{ $jadwalPerHari->get($hariIni)->count() }} mata kuliah.
                            @elseif ($hariIni)
                                Hari ini ({{ $hariIni }}) tidak ada jadwal kuliah.
                            @else
                                Hari ini (Minggu) libur perkuliahan.
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            @foreach ($jadwalPerHari as $hari => $jadwals)
                @php
                    $isHariIni = $hariIni === $hari;
                @endphp
                <div class="col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm rounded-3 bg-white h-100 {{ $isHariIni ? 'border border-primary border-2' : '' }}">
                        <div class="card-header bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold">{{ $hari }}</span>
                                @if ($isHariIni)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Hari Ini</span>
                                @endif
                            </div>
                            <span class="small text-secondary">{{ $jadwals->count() }} MK</span>
                        </div>
                        <div class="card-body p-3">
                            @forelse ($jadwals as $jadwal)
                                @php
                                    $mk = $jadwal->mataKuliah;
                                @endphp
                                <div class="border rounded-3 p-3 {{ ! $loop->last ? 'mb-2' : '' }}">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <span class="badge text-white" style="background-color: #0F294A;">
                                            <i class="bi bi-clock me-1"></i>{{ substr((string) $jadwal->jam_mulai, 0, 5) }}–{{ substr((string) $jadwal->jam_selesai, 0, 5) }}
                                        </span>
                                        <span class="badge bg-light text-dark border">{{ $mk?->sks ?? 0 }} SKS</span>
                                    </div>
                                    <div class="fw-semibold mt-2">{{ $mk?->nama_mk ?? $jadwal->kode_mk }}</div>
                                    <div class="small text-secondary mb-2">{{ $jadwal->kode_mk }} &middot; Kelas {{ $jadwal->kelas?->kode_kelas ?? '-' }}</div>
                                    <div class="small text-secondary d-flex flex-column gap-1">
                                        <span><i class="bi bi-geo-alt me-1"></i>Ruang {{ $jadwal->ruangan }}</span>
                                        <span><i class="bi bi-person me-1"></i>{{ $jadwal->dosen?->nama ?? '-' }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-secondary small py-4">
                                    Tidak ada jadwal kuliah.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card border-0 shadow-sm rounded-3 bg-white">
            <div class="card-body p-4">
                <h2 class="h5 mb-1 fw-semibold">Rekap Daftar Jadwal Perkuliahan</h2>
                <p class="text-secondary small mb-3">Urutan jadwal mingguan berdasarkan hari Senin–Sabtu.</p>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Hari</th>
                                <th>Jam</th>
                                <th>Kode MK</th>
                                <th>Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Kelas</th>
                                <th>Ruangan</th>
                                <th>Dosen Pengampu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jadwalPerHari->flatten(1) as $jadwal)
                                @php
                                    $mk = $jadwal->mataKuliah;
                                @endphp
                                <tr>
                                    <td class="fw-medium">{{ $jadwal->hari }}</td>
                                    <td>{{ substr((string) $jadwal->jam_mulai, 0, 5) }}–{{ substr((string) $jadwal->jam_selesai, 0, 5) }}</td>
                                    <td class="fw-semibold">{{ $jadwal->kode_mk }}</td>
                                    <td>{{ $mk?->nama_mk ?? '-' }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $mk?->sks ?? 0 }} SKS</span></td>
                                    <td>{{ $jadwal->kelas?->kode_kelas ?? '-' }}</td>
                                    <td>{{ $jadwal->ruangan }}</td>
                                    <td>{{ $jadwal->dosen?->nama ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-secondary py-4">
                                        Belum ada jadwal mata kuliah yang tersedia untuk KRS semester ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection
