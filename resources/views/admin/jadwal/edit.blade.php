@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1" style="color:#0F294A">Ubah Jadwal Kuliah</h3>
    <p class="text-muted mb-0">{{ $jadwal->mataKuliah->nama_mk ?? $jadwal->kode_mk }} &bull; {{ $jadwal->hari }} {{ $jadwal->jam_label }}</p>
</div>

@include('admin.jadwal._form', [
    'action' => route('admin.jadwal.update', $jadwal),
    'method' => 'PUT',
])
@endsection
