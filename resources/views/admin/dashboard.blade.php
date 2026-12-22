@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Admin')

@section('content')
    <div class="mb-4">
        <p class="mb-1 text-uppercase small fw-semibold text-secondary">Area Administrasi</p>
        <h1 class="h2 mb-0 fw-bold">Dashboard Admin</h1>
    </div>

    <section class="card border-0 shadow-sm rounded-3 bg-white mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                <div class="d-inline-flex align-items-center justify-content-center rounded-3" style="width: 3.25rem; height: 3.25rem; background-color: #e8eef5; color: #0F294A;">
                    <i class="bi bi-shield-check fs-4"></i>
                </div>
                <div>
                    <p class="mb-1 text-secondary">Selamat datang,</p>
                    <h2 class="h4 mb-0 fw-semibold">{{ Auth::user()->name }}</h2>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-4">
        <div class="mb-3">
            <h2 class="h5 mb-1 fw-bold">Ringkasan Akademik</h2>
            <p class="text-secondary small mb-0">Gambaran umum data akademik saat ini.</p>
        </div>

        <div class="row g-3">
            @foreach ($stats as $stat)
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <p class="small text-secondary fw-medium mb-0">{{ $stat['label'] }}</p>
                                <span class="d-inline-grid align-items-center justify-content-center rounded-3" style="width: 2.5rem; height: 2.5rem; background-color: #e8eef5; color: #0F294A;">
                                    @if ($stat['icon'] === 'users')
                                        <i class="bi bi-people"></i>
                                    @elseif ($stat['icon'] === 'user-check')
                                        <i class="bi bi-person-check"></i>
                                    @elseif ($stat['icon'] === 'book-open')
                                        <i class="bi bi-journal-bookmark"></i>
                                    @else
                                        <i class="bi bi-grid"></i>
                                    @endif
                                </span>
                            </div>
                            <p class="display-6 fs-2 fw-bold mt-3 mb-1">{{ $stat['value'] }}</p>
                            <p class="small text-secondary mb-0">{{ $stat['description'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom px-4 py-3">
            <h2 class="h5 mb-1 fw-bold">Informasi Akademik Terbaru</h2>
            <p class="small text-secondary mb-0">Informasi dan pengingat untuk administrator.</p>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="px-4">Informasi</th>
                        <th>Ringkasan</th>
                        <th>Tanggal</th>
                        <th class="text-end px-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($activities as $activity)
                        <tr>
                            <td class="px-4 fw-semibold">{{ $activity['title'] }}</td>
                            <td>{{ $activity['description'] }}</td>
                            <td class="text-secondary small">{{ $activity['date'] }}</td>
                            <td class="text-end px-4">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                    {{ $activity['status'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
