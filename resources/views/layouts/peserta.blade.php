@extends('layouts.app')

@section('content')
<div class="min-vh-100 mb-bottom-nav-spacer">
    <!-- Navbar Header Mobile & Desktop -->
    <header class="bg-primary text-white sticky-top shadow-sm py-3 px-3" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%) !important;">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 38px; height: 38px;">
                    <i class="bi bi-geo-alt-fill text-primary"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold tracking-tight">PKL ATTENDANCE</h6>
                    <small class="opacity-75" style="font-size: 0.75rem;">Sistem Absensi Digital</small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm rounded-pill px-3 py-1 fw-semibold" title="Keluar">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="py-3">
        @yield('peserta_content')
    </main>

    <!-- Mobile Bottom Navigation -->
    @include('components.bottom-navigation')
</div>
@endsection
