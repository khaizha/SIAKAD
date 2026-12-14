@extends('layouts.app')

@section('title', 'Pengisian KRS — SIAKAD')

@section('content')
    @php
        $status = $krs?->status ?? 'draft';
        $bisaDiedit = $krs === null || $krs->bisaDiedit();
        $persenSks = $mahasiswa->jatah_sks > 0
            ? min(100, (int) round(($totalSks / $mahasiswa->jatah_sks) * 100))
            : 0;

        $badgeStatus = match ($status) {
            'disetujui' => ['bg-success-subtle text-success border border-success-subtle', 'Disetujui'],
            'menunggu' => ['bg-warning-subtle text-warning-emphasis border border-warning-subtle', 'Pending / Menunggu Persetujuan'],
            'ditolak' => ['bg-danger-subtle text-danger border border-danger-subtle', 'Ditolak'],
            default => ['bg-secondary-subtle text-secondary border border-secondary-subtle', $krs ? 'Draft' : 'Belum Diisi (Draft)'],
        };

        $krsJadwalJson = $jadwalDiambil
            ->map(fn ($j) => [
                'id' => $j->id,
                'kode_mk' => $j->kode_mk,
                'nama_mk' => $j->mataKuliah?->nama_mk ?? $j->kode_mk,
                'hari' => $j->hari,
                'mulai' => substr((string) $j->jam_mulai, 0, 5),
                'selesai' => substr((string) $j->jam_selesai, 0, 5),
            ])
            ->values();
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="mb-1 text-uppercase small fw-semibold text-secondary">Modul Mahasiswa</p>
            <h1 class="h2 mb-1 fw-bold">Kartu Rencana Studi (KRS)</h1>
            <p class="text-secondary mb-0">
                Semester {{ $mahasiswa->semester_aktif }} &middot; Tahun Ajaran {{ $tahunAjaranAktif }}
                @if ($mahasiswa->kelas)
                    &middot; Kelas {{ $mahasiswa->kelas->kode_kelas }}
                @endif
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge px-3 py-2 fs-6 fw-medium {{ $badgeStatus[0] }}">
                Status KRS: {{ $badgeStatus[1] }}
            </span>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-2"></i>Pengubahan KRS gagal</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($status === 'ditolak' && filled($krs?->catatan_wali))
        <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
            <div class="fw-semibold mb-1"><i class="bi bi-chat-left-text me-2"></i>Catatan Revisi Dosen Wali</div>
            <p class="mb-0">{{ $krs->catatan_wali }}</p>
        </div>
    @elseif ($status === 'menunggu')
        <div class="alert alert-warning border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-hourglass-split me-2"></i>
            KRS Anda berstatus <strong>Pending / Menunggu Persetujuan</strong> dari Dosen Wali
            @if ($mahasiswa->dosenWali)
                ({{ $mahasiswa->dosenWali->nama }})
            @endif
            dan sementara terkunci dari perubahan.
        </div>
    @elseif ($status === 'disetujui')
        <div class="alert alert-success border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-patch-check me-2"></i>
            KRS Anda telah <strong>Disetujui</strong>
            @if ($krs?->verified_at)
                pada {{ $krs->verified_at->translatedFormat('d M Y H:i') }}
            @endif
            dan tidak dapat diubah lagi.
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-4">
                    <div class="small text-secondary mb-1">Total SKS Diambil</div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="display-6 fw-semibold">{{ $totalSks }}</span>
                        <span class="text-secondary">/ {{ $mahasiswa->jatah_sks }} SKS maks.</span>
                    </div>
                    <div class="progress mt-3" style="height: 8px;" role="progressbar" aria-valuenow="{{ $persenSks }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar {{ $totalSks >= $mahasiswa->jatah_sks ? 'bg-warning' : '' }}" style="width: {{ $persenSks }}%; background-color: #0F294A;"></div>
                    </div>
                    <div class="small text-secondary mt-2">
                        Sisa kuota: <strong>{{ $sisaSks }} SKS</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-4">
                    <div class="small text-secondary mb-1">Informasi Akademik</div>
                    <div class="fw-semibold fs-5 mb-1">{{ $mahasiswa->nama }}</div>
                    <div class="small text-secondary">NIM {{ $mahasiswa->nim }} &middot; {{ $mahasiswa->program_studi }}</div>
                    <div class="small text-secondary mt-2">
                        Dosen Wali:
                        <span class="text-dark fw-medium">{{ $mahasiswa->dosenWali?->nama ?? 'Belum ditetapkan' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="small text-secondary mb-1">Pengajuan KRS</div>
                        <p class="small text-secondary mb-3">
                            @if ($bisaDiedit)
                                Pastikan seluruh mata kuliah sudah sesuai sebelum diajukan ke Dosen Wali.
                            @elseif ($status === 'menunggu')
                                KRS sedang menunggu persetujuan. Anda dapat membatalkan pengajuan jika perlu mengubah mata kuliah.
                            @else
                                KRS sudah disetujui oleh Dosen Wali dan bersifat final.
                            @endif
                        </p>
                    </div>

                    @if ($status === 'menunggu')
                        <form method="POST" action="{{ route('mahasiswa.krs.cancel') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-x-circle me-1"></i>
                                Batalkan Pengajuan
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('mahasiswa.krs.submit') }}">
                            @csrf
                            <button
                                type="submit"
                                class="btn btn-primary w-100"
                                style="background-color: #0F294A; border-color: #0F294A;"
                                @disabled(! $bisaDiedit || $detailKrs->isEmpty())
                            >
                                <i class="bi bi-send me-1"></i>
                                {{ $status === 'ditolak' ? 'Ajukan Ulang KRS' : 'Ajukan KRS' }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="h5 mb-1 fw-semibold">Mata Kuliah pada KRS Saat Ini</h2>
                    <p class="text-secondary small mb-0">{{ $detailKrs->count() }} mata kuliah dipilih &middot; Total {{ $totalSks }} SKS</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Kelas</th>
                            <th>Hari &amp; Jam</th>
                            <th>Ruangan</th>
                            <th>Dosen</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($detailKrs as $detail)
                            @php
                                $jadwal = $detail->jadwal;
                                $mk = $detail->mataKuliah ?? $jadwal?->mataKuliah;
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $detail->kode_mk }}</td>
                                <td>
                                    <div class="fw-medium">{{ $mk?->nama_mk ?? '-' }}</div>
                                    <div class="small text-secondary">{{ $mk?->kategori ?? 'Wajib' }} &middot; Semester {{ $mk?->semester ?? '-' }}</div>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $mk?->sks ?? 0 }} SKS</span></td>
                                <td>{{ $jadwal?->kelas?->kode_kelas ?? '-' }}</td>
                                <td>
                                    @if ($jadwal)
                                        {{ $jadwal->hari }}, {{ substr((string) $jadwal->jam_mulai, 0, 5) }}–{{ substr((string) $jadwal->jam_selesai, 0, 5) }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $jadwal?->ruangan ?? '-' }}</td>
                                <td>{{ $jadwal?->dosen?->nama ?? '-' }}</td>
                                <td class="text-end">
                                    @if ($bisaDiedit)
                                        <form method="POST" action="{{ route('mahasiswa.krs.items.destroy', $detail) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash me-1"></i>Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-secondary small">Terkunci</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-secondary py-4">
                                    Belum ada mata kuliah yang ditambahkan ke KRS semester ini. Silakan pilih dari daftar jadwal aktif di bawah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div>
                    <h2 class="h5 mb-1 fw-semibold">Daftar Jadwal Mata Kuliah Aktif</h2>
                    <p class="text-secondary small mb-0">
                        Kurikulum aktif tahun ajaran {{ $tahunAjaranAktif }} untuk Program Studi {{ $mahasiswa->program_studi }}.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <input
                        type="search"
                        id="filter-jadwal"
                        class="form-control form-control-sm"
                        style="min-width: 220px;"
                        placeholder="Cari kode, mata kuliah, dosen..."
                        aria-label="Cari jadwal mata kuliah"
                    >
                    @if ($mahasiswa->kelas_id)
                        <select id="filter-kelas" class="form-select form-select-sm" style="width: auto;" aria-label="Filter kelas">
                            <option value="all">Semua Kelas</option>
                            <option value="mine">Kelas Saya ({{ $mahasiswa->kelas?->kode_kelas }})</option>
                        </select>
                    @endif
                </div>
            </div>

            @if ($bisaDiedit)
                <form id="form-krs-batch" method="POST" action="{{ route('mahasiswa.krs.items.store') }}">
                    @csrf
                </form>

                <div class="border rounded-3 bg-light p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <div class="small text-secondary">Kalkulasi Real-Time Pilihan Baru</div>
                        <div class="fw-semibold" id="live-sks-summary">
                            Dipilih: <span id="live-selected-sks">0</span> SKS &middot;
                            Estimasi Total: <span id="live-total-sks">{{ $totalSks }}</span> / {{ $mahasiswa->jatah_sks }} SKS
                        </div>
                        <div class="small text-danger mt-1 d-none" id="live-validation-warning"></div>
                    </div>

                    <button
                        type="submit"
                        form="form-krs-batch"
                        id="btn-submit-batch"
                        class="btn btn-primary btn-sm px-3"
                        style="background-color: #0F294A; border-color: #0F294A;"
                        disabled
                    >
                        <i class="bi bi-plus-circle me-1"></i>Tambah Mata Kuliah Terpilih
                    </button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabel-jadwal-aktif">
                    <thead class="table-light">
                        <tr>
                            @if ($bisaDiedit)
                                <th style="width: 42px;">Pilih</th>
                            @endif
                            <th>Kode</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Kelas</th>
                            <th>Hari &amp; Jam</th>
                            <th>Ruangan</th>
                            <th>Dosen Pengampu</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jadwalsAktif as $jadwal)
                            @php
                                $mk = $jadwal->mataKuliah;
                                $sksMk = (int) ($mk?->sks ?? 0);
                                $sudahDiambil = in_array($jadwal->kode_mk, $kodeMkDiambil, true);
                                $jadwalBentrok = $jadwalDiambil->first(fn ($existing) => $jadwal->bentrokDengan($existing));
                                $melebihiSks = ! $sudahDiambil && ($totalSks + $sksMk > $mahasiswa->jatah_sks);
                                $isKelasSaya = $mahasiswa->kelas_id !== null && $jadwal->kelas_id === $mahasiswa->kelas_id;
                                $bisaDitambah = $bisaDiedit && ! $sudahDiambil && $jadwalBentrok === null && ! $melebihiSks;
                            @endphp
                            <tr
                                class="jadwal-row"
                                data-search="{{ strtolower(implode(' ', [$jadwal->kode_mk, $mk?->nama_mk ?? '', $jadwal->dosen?->nama ?? '', $jadwal->kelas?->kode_kelas ?? '', $jadwal->hari])) }}"
                                data-kelas-saya="{{ $isKelasSaya ? '1' : '0' }}"
                            >
                                @if ($bisaDiedit)
                                    <td>
                                        <input
                                            type="checkbox"
                                            class="form-check-input jadwal-checkbox"
                                            form="form-krs-batch"
                                            name="jadwal_ids[]"
                                            value="{{ $jadwal->id }}"
                                            data-kode="{{ $jadwal->kode_mk }}"
                                            data-nama="{{ $mk?->nama_mk ?? $jadwal->kode_mk }}"
                                            data-sks="{{ $sksMk }}"
                                            data-hari="{{ $jadwal->hari }}"
                                            data-mulai="{{ substr((string) $jadwal->jam_mulai, 0, 5) }}"
                                            data-selesai="{{ substr((string) $jadwal->jam_selesai, 0, 5) }}"
                                            aria-label="Pilih {{ $mk?->nama_mk ?? $jadwal->kode_mk }}"
                                            @disabled(! $bisaDitambah)
                                        >
                                    </td>
                                @endif
                                <td class="fw-semibold">{{ $jadwal->kode_mk }}</td>
                                <td>
                                    <div class="fw-medium">{{ $mk?->nama_mk ?? '-' }}</div>
                                    <div class="small text-secondary">
                                        Semester {{ $mk?->semester ?? '-' }} &middot; {{ $mk?->kategori ?? 'Wajib' }}
                                    </div>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $sksMk }} SKS</span></td>
                                <td>
                                    <span>{{ $jadwal->kelas?->kode_kelas ?? '-' }}</span>
                                    @if ($isKelasSaya)
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1">Kelas Anda</span>
                                    @endif
                                </td>
                                <td>{{ $jadwal->hari }}, {{ substr((string) $jadwal->jam_mulai, 0, 5) }}–{{ substr((string) $jadwal->jam_selesai, 0, 5) }}</td>
                                <td>{{ $jadwal->ruangan }}</td>
                                <td>{{ $jadwal->dosen?->nama ?? '-' }}</td>
                                <td class="text-end">
                                    @if (! $bisaDiedit)
                                        <span class="badge bg-secondary-subtle text-secondary border">KRS Terkunci</span>
                                    @elseif ($sudahDiambil)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Sudah Diambil</span>
                                    @elseif ($jadwalBentrok !== null)
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle" title="Bentrok dengan {{ $jadwalBentrok->mataKuliah?->nama_mk }}">
                                            Bentrok Jadwal
                                        </span>
                                    @elseif ($melebihiSks)
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                            Melebihi SKS
                                        </span>
                                    @else
                                        <form method="POST" action="{{ route('mahasiswa.krs.items.store') }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">
                                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-plus-lg me-1"></i>Tambah
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $bisaDiedit ? 9 : 8 }}" class="text-center text-secondary py-4">
                                    Belum ada jadwal mata kuliah aktif yang tersedia untuk program studi Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const filterInput = document.getElementById('filter-jadwal');
            const filterKelas = document.getElementById('filter-kelas');
            const rows = Array.from(document.querySelectorAll('.jadwal-row'));

            const applyFilter = () => {
                const keyword = (filterInput?.value || '').trim().toLowerCase();
                const kelasMode = filterKelas?.value || 'all';

                rows.forEach((row) => {
                    const text = row.dataset.search || '';
                    const isMine = row.dataset.kelasSaya === '1';
                    const matchKeyword = keyword === '' || text.includes(keyword);
                    const matchKelas = kelasMode === 'all' || isMine;

                    row.classList.toggle('d-none', !(matchKeyword && matchKelas));
                });
            };

            filterInput?.addEventListener('input', applyFilter);
            filterKelas?.addEventListener('change', applyFilter);

            const checkboxes = Array.from(document.querySelectorAll('.jadwal-checkbox'));
            if (checkboxes.length === 0) {
                return;
            }

            const existingSchedules = @json($krsJadwalJson);
            const currentSks = {{ $totalSks }};
            const maxSks = {{ $mahasiswa->jatah_sks }};
            const selectedSksEl = document.getElementById('live-selected-sks');
            const totalSksEl = document.getElementById('live-total-sks');
            const warningEl = document.getElementById('live-validation-warning');
            const submitBatchBtn = document.getElementById('btn-submit-batch');

            const isConflict = (a, b) => a.hari === b.hari && a.mulai < b.selesai && a.selesai > b.mulai;

            const updateLiveSummary = () => {
                const selected = checkboxes
                    .filter((cb) => cb.checked)
                    .map((cb) => ({
                        kode: cb.dataset.kode,
                        nama: cb.dataset.nama,
                        sks: Number(cb.dataset.sks || 0),
                        hari: cb.dataset.hari,
                        mulai: cb.dataset.mulai,
                        selesai: cb.dataset.selesai,
                    }));

                const addedSks = selected.reduce((sum, item) => sum + item.sks, 0);
                const estimatedTotal = currentSks + addedSks;

                if (selectedSksEl) selectedSksEl.textContent = String(addedSks);
                if (totalSksEl) totalSksEl.textContent = String(estimatedTotal);

                const errors = [];

                if (estimatedTotal > maxSks) {
                    errors.push(`Total SKS (${estimatedTotal} SKS) melebihi batas maksimal ${maxSks} SKS.`);
                }

                const seenCodes = new Map();
                for (let i = 0; i < selected.length; i += 1) {
                    const item = selected[i];

                    if (seenCodes.has(item.kode)) {
                        errors.push(`Mata kuliah ${item.kode} (${item.nama}) dipilih lebih dari satu kali.`);
                        break;
                    }
                    seenCodes.set(item.kode, true);

                    const conflictExisting = existingSchedules.find((ex) => isConflict(item, ex));
                    if (conflictExisting) {
                        errors.push(`Jadwal ${item.nama} bentrok dengan ${conflictExisting.nama_mk}.`);
                        break;
                    }

                    for (let j = i + 1; j < selected.length; j += 1) {
                        if (isConflict(item, selected[j])) {
                            errors.push(`Jadwal ${item.nama} bentrok dengan ${selected[j].nama}.`);
                            break;
                        }
                    }

                    if (errors.length > 0) {
                        break;
                    }
                }

                if (warningEl) {
                    if (errors.length > 0) {
                        warningEl.textContent = errors[0];
                        warningEl.classList.remove('d-none');
                    } else {
                        warningEl.textContent = '';
                        warningEl.classList.add('d-none');
                    }
                }

                if (submitBatchBtn) {
                    submitBatchBtn.disabled = selected.length === 0 || errors.length > 0;
                }
            };

            checkboxes.forEach((cb) => cb.addEventListener('change', updateLiveSummary));
            updateLiveSummary();
        })();
    </script>
@endsection
