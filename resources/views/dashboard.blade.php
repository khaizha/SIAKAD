@extends('layouts.app')

@section('title', 'Dashboard Dosen')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color:#0F294A;">Dashboard Dosen</h4>
        <p class="text-muted mb-0">
            {{ $hariIni }}, {{ now()->locale('id')->translatedFormat('d F Y') }}
            @if ($tahunAjaran) · Tahun ajaran {{ $tahunAjaran }} @endif
        </p>
    </div>

    {{-- Profil dosen + kartu verifikasi KRS --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-{{ $dosen->is_wali ? 8 : 12 }}">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-4 d-flex align-items-center gap-4">
                    @if (auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Foto {{ $dosen->nama }}"
                             class="rounded-3 object-fit-cover" style="width:96px;height:96px;">
                    @else
                        <div class="rounded-3 d-flex align-items-center justify-content-center text-white fs-1 fw-bold flex-shrink-0"
                             style="width:96px;height:96px;background:#0F294A;">
                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($dosen->nama, 0, 1)) }}
                        </div>
                    @endif

                    <div>
                        <h5 class="fw-bold mb-1">{{ $dosen->nama }}</h5>
                        <div class="text-primary small mb-3">{{ $dosen->program_studi }}</div>
                        <div class="row g-4">
                            <div class="col-auto">
                                <div class="text-muted small text-uppercase">NIDN</div>
                                <div class="fw-semibold">{{ $dosen->nidn }}</div>
                            </div>
                            <div class="col-auto">
                                <div class="text-muted small text-uppercase">Jabatan</div>
                                <div class="fw-semibold">{{ $dosen->jabatan }}</div>
                            </div>
                            <div class="col-auto">
                                <div class="text-muted small text-uppercase">Status</div>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    {{ $dosen->is_wali ? 'Dosen Wali' : 'Dosen' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if ($dosen->is_wali)
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 h-100 text-white" style="background:#0F294A;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <i class="bi bi-bell fs-4"></i>
                        @if ($krsMenunggu > 0)
                            <span class="badge bg-danger">PENTING</span>
                        @endif
                    </div>
                    <h5 class="fw-bold">Verifikasi KRS</h5>
                    <p class="small opacity-75 mb-3">
                        @if ($krsMenunggu > 0)
                            Terdapat {{ $krsMenunggu }} mahasiswa bimbingan yang menunggu verifikasi KRS.
                        @else
                            Tidak ada KRS mahasiswa bimbingan yang menunggu verifikasi.
                        @endif
                    </p>
                    <a href="{{ url('/dosen/perwalian') }}" class="btn btn-light btn-sm mt-auto align-self-start">
                        Verifikasi Sekarang <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- Ringkasan angka --}}
    <div class="row g-3 mb-4">
        @foreach ([
            ['Mata Kuliah Diampu', $stat['mata_kuliah'], 'bi-journal-bookmark'],
            ['Kelas Diampu', $stat['kelas'], 'bi-people'],
            ['Pertemuan / Minggu', $stat['pertemuan'], 'bi-calendar-week'],
        ] as [$label, $nilai, $ikon])
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3 bg-white">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi {{ $ikon }} fs-2 text-primary"></i>
                        <div>
                            <div class="fs-4 fw-bold lh-1">{{ $nilai }}</div>
                            <div class="text-muted small">{{ $label }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        {{-- Jadwal mengajar hari ini --}}
        <div class="col-lg-6">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Jadwal Mengajar Hari Ini</h6>
                <a href="{{ route('dosen.jadwal') }}" class="small text-decoration-none">Lihat semua jadwal</a>
            </div>

            @forelse ($jadwalHariIni as $j)
                <div class="card border-0 shadow-sm rounded-3 bg-white mb-2">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="text-center bg-primary-subtle rounded-3 px-3 py-2 flex-shrink-0">
                            <div class="fw-bold">{{ substr($j->jam_mulai, 0, 5) }}</div>
                            <div class="small text-muted">s/d {{ substr($j->jam_selesai, 0, 5) }}</div>
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $j->mataKuliah->nama_mk ?? $j->kode_mk }}</div>
                            <div class="small text-muted">
                                <i class="bi bi-geo-alt"></i> {{ $j->ruangan }}
                                &nbsp;·&nbsp; <i class="bi bi-people"></i> {{ $j->kelas->nama_kelas ?? '-' }}
                                ({{ $j->jumlah_peserta }} mahasiswa)
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card border-0 shadow-sm rounded-3 bg-white">
                    <div class="card-body text-center text-muted py-4">
                        <i class="bi bi-calendar-x fs-2 d-block mb-1"></i>
                        Tidak ada jadwal mengajar hari ini.
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Daftar mata kuliah yang diampu --}}
        <div class="col-lg-6">
            <h6 class="fw-bold mb-2">Daftar Mata Kuliah Semester Ini</h6>

            @forelse ($mataKuliahDiampu as $kode => $items)
                @php $mk = $items->first()->mataKuliah; @endphp
                <div class="card border-0 shadow-sm rounded-3 bg-white mb-2">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="fw-semibold">{{ $mk->nama_mk ?? $kode }}</div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                        </div>
                        <div class="small text-muted">
                            {{ $kode }} · {{ $mk->sks ?? '-' }} SKS ·
                            Kelas {{ $items->pluck('kelas.nama_kelas')->filter()->unique()->implode(', ') ?: '-' }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="card border-0 shadow-sm rounded-3 bg-white">
                    <div class="card-body text-center text-muted py-4">Belum ada mata kuliah yang diampu.</div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
