@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <style>
        .dashboard-card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 0.75rem 2rem rgba(15, 41, 74, 0.07);
        }

        .welcome-icon {
            display: grid;
            width: 3.25rem;
            height: 3.25rem;
            place-items: center;
            border-radius: 0.9rem;
            background: #e8eef5;
            color: #0F294A;
            font-size: 1.25rem;
            font-weight: 700;
        }
    </style>

    <div class="mb-4">
        <p class="mb-1 text-uppercase small fw-semibold text-secondary">Area Administrasi</p>
        <h1 class="h2 mb-0 fw-bold">Dashboard Admin</h1>
    </div>

    <section class="dashboard-card card">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                <div class="welcome-icon" aria-hidden="true">S</div>
                <div>
                    <p class="mb-1 text-secondary">Selamat datang,</p>
                    <h2 class="h4 mb-0 fw-semibold">{{ Auth::user()->name }}</h2>
                </div>
            </div>

            <hr class="my-4">

            <p class="mb-0 text-secondary">
                Ini adalah halaman awal dashboard Admin SIAKAD. Ringkasan dan fitur administrasi akademik akan tersedia di sini.
            </p>
        </div>
    </section>
@endsection
