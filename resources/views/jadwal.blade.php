@extends('layouts.app')

@section('title', 'Jadwal Mengajar')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color:#0F294A;">Jadwal Mengajar</h4>
        <p class="text-muted mb-0">
            {{ $dosen->nama }} · NIDN {{ $dosen->nidn }}
            @if ($tahunAjaran) · Tahun ajaran {{ $tahunAjaran }} @endif
        </p>
    </div>

    @forelse ($jadwalPerHari as $hari => $jadwals)
        <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
            <div class="card-header bg-white border-0 pt-3 d-flex align-items-center gap-2">
                <h6 class="fw-bold mb-0">{{ $hari }}</h6>
                @if ($hari === $hariIni)
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Hari ini</span>
                @endif
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Jam</th>
                            <th>Kode MK</th>
                            <th>Mata Kuliah</th>
                            <th class="text-center">SKS</th>
                            <th>Kelas</th>
                            <th>Ruangan</th>
                            <th class="text-center">Mahasiswa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jadwals as $j)
                            <tr>
                                <td class="text-nowrap">{{ substr($j->jam_mulai, 0, 5) }} – {{ substr($j->jam_selesai, 0, 5) }}</td>
                                <td>{{ $j->kode_mk }}</td>
                                <td class="fw-semibold">{{ $j->mataKuliah->nama_mk ?? '-' }}</td>
                                <td class="text-center">{{ $j->mataKuliah->sks ?? '-' }}</td>
                                <td>{{ $j->kelas->nama_kelas ?? '-' }}</td>
                                <td>{{ $j->ruangan }}</td>
                                <td class="text-center">{{ $j->jumlah_peserta }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm rounded-3 bg-white">
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                Belum ada jadwal mengajar untuk Anda.
            </div>
        </div>
    @endforelse
</div>
@endsection
