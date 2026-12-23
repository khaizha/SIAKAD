@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1" style="color:#0F294A">Tambah Jadwal Kuliah</h3>
    <p class="text-muted mb-0">Sistem akan menolak jadwal jika ruangan atau dosen bentrok.</p>
</div>

@include('admin.jadwal._form', [
    'action' => route('admin.jadwal.store'),
    'method' => 'POST',
])
@endsection
