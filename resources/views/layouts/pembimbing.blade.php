@extends('layouts.app')

@section('content')
<div class="d-flex min-vh-100">
    <!-- Sidebar Desktop -->
    <aside class="bg-dark text-white d-none d-lg-flex flex-column flex-shrink-0 p-3 shadow" style="width: 260px; background-color: #1e293b !important;">
        <a href="{{ route('pembimbing.beranda') }}" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none px-2">
            <i class="bi bi-person-workspace fs-3 text-info me-2"></i>
            <span class="fs-5 fw-bold">Pembimbing PKL</span>
        </a>
        <hr class="border-secondary my-3">
        <ul class="nav nav-pills flex-column mb-auto gap-1">
            <li class="nav-item">
                <a href="{{ route('pembimbing.beranda') }}" class="nav-link text-white {{ request()->routeIs('pembimbing.beranda') ? 'active bg-info' : '' }} rounded-3 py-2 px-3">
                    <i class="bi bi-speedometer2 me-2"></i> Beranda
                </a>
            </li>
            <li>
                <a href="{{ route('pembimbing.absensi.monitoring') }}" class="nav-link text-white {{ request()->routeIs('pembimbing.absensi.*') ? 'active bg-info' : '' }} rounded-3 py-2 px-3">
                    <i class="bi bi-geo-alt-fill me-2"></i> Monitoring Absensi
                </a>
            </li>
            <li>
                <a href="{{ route('pembimbing.pengajuan.index') }}" class="nav-link text-white {{ request()->routeIs('pembimbing.pengajuan.*') ? 'active bg-info' : '' }} rounded-3 py-2 px-3">
                    <i class="bi bi-file-earmark-text-fill me-2"></i> Periksa Pengajuan
                </a>
            </li>
            <li>
                <a href="{{ route('pembimbing.rekap.index') }}" class="nav-link text-white {{ request()->routeIs('pembimbing.rekap.*') ? 'active bg-info' : '' }} rounded-3 py-2 px-3">
                    <i class="bi bi-file-spreadsheet-fill me-2"></i> Rekapitulasi
                </a>
            </li>
        </ul>
        <hr class="border-secondary">
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle px-2" id="dropdownUser2" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle fs-4 me-2"></i>
                <strong>{{ auth()->user()->name }}</strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser2">
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger fw-semibold">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </aside>

    <!-- Content Area -->
    <div class="flex-grow-1 d-flex flex-column">
        <!-- Top Navbar -->
        <header class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm px-3 py-2">
            <div class="container-fluid">
                <button class="btn btn-outline-info d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#spvSidebarOffcanvas">
                    <i class="bi bi-list fs-4"></i>
                </button>

                <span class="navbar-brand mb-0 h1 fw-bold text-info">Pembimbing PKL</span>

                <div class="d-flex align-items-center gap-3">
                    <div class="d-none d-sm-block text-end">
                        <div class="fw-bold text-dark">{{ auth()->user()->name }}</div>
                        <small class="text-muted">Pembimbing Lapangan</small>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-1">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Offcanvas Sidebar Mobile -->
        <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="spvSidebarOffcanvas" style="background-color: #1e293b !important;">
            <div class="offcanvas-header border-bottom border-secondary">
                <h5 class="offcanvas-title fw-bold text-white"><i class="bi bi-person-workspace text-info me-2"></i> Menu Pembimbing</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="nav nav-pills flex-column gap-2">
                    <li><a href="{{ route('pembimbing.beranda') }}" class="nav-link text-white {{ request()->routeIs('pembimbing.beranda') ? 'active bg-info' : '' }}"><i class="bi bi-speedometer2 me-2"></i> Beranda</a></li>
                    <li><a href="{{ route('pembimbing.absensi.monitoring') }}" class="nav-link text-white {{ request()->routeIs('pembimbing.absensi.*') ? 'active bg-info' : '' }}"><i class="bi bi-geo-alt-fill me-2"></i> Monitoring Absensi</a></li>
                    <li><a href="{{ route('pembimbing.pengajuan.index') }}" class="nav-link text-white {{ request()->routeIs('pembimbing.pengajuan.*') ? 'active bg-info' : '' }}"><i class="bi bi-file-earmark-text-fill me-2"></i> Periksa Pengajuan</a></li>
                    <li><a href="{{ route('pembimbing.rekap.index') }}" class="nav-link text-white {{ request()->routeIs('pembimbing.rekap.*') ? 'active bg-info' : '' }}"><i class="bi bi-file-spreadsheet-fill me-2"></i> Rekapitulasi</a></li>
                </ul>
            </div>
        </div>

        <main class="p-3 p-md-4 flex-grow-1">
            @yield('pembimbing_content')
        </main>
    </div>
</div>
@endsection
