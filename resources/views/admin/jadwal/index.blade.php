@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1" style="color:#0F294A">Manajemen Jadwal Kuliah</h3>
        <p class="text-muted mb-0">
            Kelola waktu, ruangan, dan penugasan dosen untuk semester {{ config('siakad.tahun_ajaran_aktif') }}.
        </p>
    </div>
    <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Jadwal
    </a>
</div>

{{-- Hapus 2 blok alert ini kalau layouts.app (Izha) sudah menampilkan flash message --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Filter & pencarian --}}
<div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.jadwal.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-lg-3">
                <label class="form-label small text-uppercase text-muted">Cari</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="Mata kuliah, dosen, atau ruangan...">
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label small text-uppercase text-muted">Hari</label>
                <select name="hari" class="form-select">
                    <option value="">Semua Hari</option>
                    @foreach ($daftarHari as $h)
                        <option value="{{ $h }}" @selected(request('hari') === $h)>{{ $h }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label small text-uppercase text-muted">Semester</label>
                <select name="semester" class="form-select">
                    <option value="">Semua Semester</option>
                    @foreach ($daftarSemester as $s)
                        <option value="{{ $s }}" @selected((string) request('semester') === (string) $s)>Semester {{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label small text-uppercase text-muted">Kelas</label>
                <select name="kelas_id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach ($daftarKelas as $k)
                        <option value="{{ $k->id }}" @selected((string) request('kelas_id') === (string) $k->id)>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label small text-uppercase text-muted">Ruangan</label>
                <select name="ruangan" class="form-select">
                    <option value="">Semua Ruangan</option>
                    @foreach ($daftarRuangan as $r)
                        <option value="{{ $r }}" @selected(request('ruangan') === $r)>{{ $r }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-1 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill" title="Terapkan filter">
                    <i class="bi bi-funnel"></i>
                </button>
                <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-secondary" title="Reset">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel jadwal --}}
<div class="card border-0 shadow-sm rounded-3 bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mata Kuliah</th>
                    <th>Dosen Pengampu</th>
                    <th>Waktu &amp; Hari</th>
                    <th>Kelas</th>
                    <th>Ruangan</th>
                    <th>Tahun Ajaran</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jadwals as $j)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $j->mataKuliah->nama_mk ?? '-' }}</div>
                            <small class="text-muted">
                                {{ $j->kode_mk }} &bull; {{ $j->mataKuliah->sks ?? '-' }} SKS
                                &bull; Smt {{ $j->mataKuliah->semester ?? '-' }}
                            </small>
                        </td>
                        <td>{{ $j->dosen->nama ?? $j->nidn }}</td>
                        <td>
                            <div class="fw-semibold text-primary">{{ $j->hari }}</div>
                            <small class="text-muted">{{ $j->jam_label }} WIB</small>
                        </td>
                        <td>{{ $j->kelas->nama_kelas ?? '-' }}</td>
                        <td>
                            <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis border border-primary-subtle">
                                {{ $j->ruangan }}
                            </span>
                        </td>
                        <td>{{ $j->tahun_ajaran }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.jadwal.edit', $j) }}" class="btn btn-sm btn-outline-primary" title="Ubah">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('admin.jadwal.destroy', $j) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus jadwal {{ $j->mataKuliah->nama_mk ?? $j->kode_mk }} ({{ $j->hari }} {{ $j->jam_label }})?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-calendar-x fs-3 d-block mb-2"></i>
                            Belum ada jadwal yang cocok dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($jadwals->total() > 0)
        <div class="card-footer bg-white border-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $jadwals->firstItem() }}-{{ $jadwals->lastItem() }} dari {{ $jadwals->total() }} jadwal
            </small>
            {{ $jadwals->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
