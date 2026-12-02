@extends('layouts.admin')

@section('content')
    @php
        $totalAspirasi = $transaksiWait + $transaksiProgress + $transaksiDone + $transaksiReject;
    @endphp

    <div class="container-fluid py-2">
        <div class="mb-4 pb-1">
            <h1 class="fw-bold mb-1 text-dark">Selamat Datang</h1>
            <h4 class="fw-bold text-warning mb-0">{{ Auth::user()->name }}</h4>
        </div>

        <div class="row g-4">
            {{-- 1. Menunggu --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ route('admin.transaksi.index') }}" class="card border-0 rounded-4 shadow-sm text-decoration-none text-dark p-4 h-100">
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-warning text-white p-3 lh-1 d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-hourglass fs-4"></i>
                        </div>
                        <div class="w-100">
                            <div class="fw-bold fs-5 mb-2">Menunggu</div>
                            <div class="display-6 fw-bold lh-1 mb-3">{{ $transaksiWait }}</div>
                            <div class="d-flex align-items-center justify-content-between text-muted small fw-medium">
                                <span>dari {{ $totalAspirasi }} Total</span>
                                <i class="bi bi-arrow-right fs-6"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            {{-- 2. Proses --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ route('admin.transaksi.index') }}" class="card border-0 rounded-4 shadow-sm text-decoration-none text-dark p-4 h-100">
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-primary text-white p-3 lh-1 d-flex align-items-center justify-content-center flex-shrink-0">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                                <line x1="12" y1="3" x2="12" y2="6.5" />
                                <line x1="12" y1="17.5" x2="12" y2="21" />
                                <line x1="3" y1="12" x2="6.5" y2="12" />
                                <line x1="17.5" y1="12" x2="21" y2="12" />
                                <line x1="5.6" y1="5.6" x2="8.1" y2="8.1" />
                                <line x1="15.9" y1="15.9" x2="18.4" y2="18.4" />
                                <line x1="18.4" y1="5.6" x2="15.9" y2="8.1" />
                                <line x1="8.1" y1="15.9" x2="5.6" y2="18.4" />
                            </svg>
                        </div>
                        <div class="w-100">
                            <div class="fw-bold fs-5 mb-2">Proses</div>
                            <div class="display-6 fw-bold lh-1 mb-3">{{ $transaksiProgress }}</div>
                            <div class="d-flex align-items-center justify-content-between text-muted small fw-medium">
                                <span>dari {{ $totalAspirasi }} Total</span>
                                <i class="bi bi-arrow-right fs-6"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            {{-- 3. Selesai --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ route('admin.transaksi.index') }}" class="card border-0 rounded-4 shadow-sm text-decoration-none text-dark p-4 h-100">
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-success text-white p-3 lh-1 d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-check-square fs-4"></i>
                        </div>
                        <div class="w-100">
                            <div class="fw-bold fs-5 mb-2">Selesai</div>
                            <div class="display-6 fw-bold lh-1 mb-3">{{ $transaksiDone }}</div>
                            <div class="d-flex align-items-center justify-content-between text-muted small fw-medium">
                                <span>dari {{ $totalAspirasi }} Total</span>
                                <i class="bi bi-arrow-right fs-6"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            {{-- 4. Ditolak --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ route('admin.transaksi.index') }}" class="card border-0 rounded-4 shadow-sm text-decoration-none text-dark p-4 h-100">
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-danger text-white p-3 lh-1 d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="bi bi-x-square fs-4"></i>
                        </div>
                        <div class="w-100">
                            <div class="fw-bold fs-5 mb-2">Ditolak</div>
                            <div class="display-6 fw-bold lh-1 mb-3">{{ $transaksiReject }}</div>
                            <div class="d-flex align-items-center justify-content-between text-muted small fw-medium">
                                <span>dari {{ $totalAspirasi }} Total</span>
                                <i class="bi bi-arrow-right fs-6"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
@endsection