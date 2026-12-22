@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
    <div class="mb-4">
        <p class="mb-1 text-uppercase small fw-semibold text-secondary">Portal Akademik</p>
        <h1 class="h2 mb-0 fw-bold">Dashboard Mahasiswa</h1>
    </div>

    <section class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                <div class="d-inline-flex align-items-center justify-content-center rounded-3" style="width: 3.25rem; height: 3.25rem; background-color: #e8eef5; color: #0F294A;">
                    <i class="bi bi-mortarboard fs-4" aria-hidden="true"></i>
                </div>
                <div>
                    <p class="mb-1 text-secondary">Selamat datang,</p>
                    <h2 class="h4 mb-0 fw-semibold">{{ Auth::user()->name }}</h2>
                </div>
            </div>

            <hr class="my-4">

            <p class="mb-0 text-secondary">
                Ini adalah halaman awal dashboard Mahasiswa SIAKAD. Informasi akademik Anda akan tersedia di sini.
            </p>
        </div>
    </section>
@endsection
