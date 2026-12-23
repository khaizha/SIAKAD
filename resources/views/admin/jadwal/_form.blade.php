{{-- Variabel: $jadwal, $mataKuliahs, $dosens, $kelasList, $daftarHari, $daftarRuangan, $action, $method --}}
<div class="card border-0 shadow-sm rounded-3 bg-white">
    <div class="card-body p-4">

        {{-- Pesan bentrok dari validasi anti-bentrok --}}
        @if ($errors->has('bentrok'))
            <div class="alert alert-danger">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-1"></i> Jadwal bentrok, tidak dapat disimpan:</div>
                <ul class="mb-0">
                    @foreach ($errors->get('bentrok') as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $action }}" method="POST" novalidate>
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Mata Kuliah</label>
                    <select name="kode_mk" class="form-select @error('kode_mk') is-invalid @enderror">
                        <option value="">-- Pilih mata kuliah --</option>
                        @foreach ($mataKuliahs as $mk)
                            <option value="{{ $mk->kode_mk }}" @selected(old('kode_mk', $jadwal->kode_mk) == $mk->kode_mk)>
                                {{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->sks }} SKS, Smt {{ $mk->semester }})
                            </option>
                        @endforeach
                    </select>
                    @error('kode_mk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Dosen Pengampu</label>
                    <select name="nidn" class="form-select @error('nidn') is-invalid @enderror">
                        <option value="">-- Pilih dosen --</option>
                        @foreach ($dosens as $d)
                            <option value="{{ $d->nidn }}" @selected(old('nidn', $jadwal->nidn) == $d->nidn)>
                                {{ $d->nama }} ({{ $d->nidn }})
                            </option>
                        @endforeach
                    </select>
                    @error('nidn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kelas</label>
                    <select name="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror">
                        <option value="">-- Pilih kelas --</option>
                        @foreach ($kelasList as $k)
                            <option value="{{ $k->id }}" @selected(old('kelas_id', $jadwal->kelas_id) == $k->id)>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                    @error('kelas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran"
                           value="{{ old('tahun_ajaran', $jadwal->tahun_ajaran ?? config('siakad.tahun_ajaran_aktif')) }}"
                           class="form-control @error('tahun_ajaran') is-invalid @enderror"
                           placeholder="2026/2027">
                    @error('tahun_ajaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Hari</label>
                    <select name="hari" class="form-select @error('hari') is-invalid @enderror">
                        <option value="">-- Pilih hari --</option>
                        @foreach ($daftarHari as $h)
                            <option value="{{ $h }}" @selected(old('hari', $jadwal->hari) === $h)>{{ $h }}</option>
                        @endforeach
                    </select>
                    @error('hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time" name="jam_mulai"
                           value="{{ substr((string) old('jam_mulai', $jadwal->jam_mulai), 0, 5) }}"
                           class="form-control @error('jam_mulai') is-invalid @enderror">
                    @error('jam_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time" name="jam_selesai"
                           value="{{ substr((string) old('jam_selesai', $jadwal->jam_selesai), 0, 5) }}"
                           class="form-control @error('jam_selesai') is-invalid @enderror">
                    @error('jam_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Ruangan</label>
                    <input type="text" name="ruangan" list="daftar-ruangan"
                           value="{{ old('ruangan', $jadwal->ruangan) }}"
                           class="form-control @error('ruangan') is-invalid @enderror"
                           placeholder="Contoh: Lab Komputer 1" autocomplete="off">
                    <datalist id="daftar-ruangan">
                        @foreach ($daftarRuangan as $r)
                            <option value="{{ $r }}">
                        @endforeach
                    </datalist>
                    @error('ruangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">Pilih dari saran agar penulisan ruangan konsisten (dipakai untuk cek bentrok).</div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
</div>
