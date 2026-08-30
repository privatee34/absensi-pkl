<nav class="navbar fixed-bottom bg-white border-top shadow-lg py-2 d-md-none" style="border-top-left-radius: 20px; border-top-right-radius: 20px;">
    <div class="container-fluid d-flex justify-content-around align-items-center text-center px-0">
        <a href="{{ route('peserta.beranda') }}" class="text-decoration-none nav-link-custom {{ request()->routeIs('peserta.beranda') ? 'active-nav' : '' }}">
            <i class="bi bi-house-door-fill fs-4 d-block"></i>
            <span class="small-font fw-semibold">Beranda</span>
        </a>
        <a href="{{ route('peserta.riwayat') }}" class="text-decoration-none nav-link-custom {{ request()->routeIs('peserta.riwayat') ? 'active-nav' : '' }}">
            <i class="bi bi-clock-history fs-4 d-block"></i>
            <span class="small-font fw-semibold">Riwayat</span>
        </a>
        <a href="{{ route('peserta.pengajuan.index') }}" class="text-decoration-none nav-link-custom {{ request()->routeIs('peserta.pengajuan.*') ? 'active-nav' : '' }}">
            <i class="bi bi-file-earmark-text-fill fs-4 d-block"></i>
            <span class="small-font fw-semibold">Pengajuan</span>
        </a>
        <a href="{{ route('peserta.jadwal') }}" class="text-decoration-none nav-link-custom {{ request()->routeIs('peserta.jadwal') ? 'active-nav' : '' }}">
            <i class="bi bi-calendar-week-fill fs-4 d-block"></i>
            <span class="small-font fw-semibold">Jadwal</span>
        </a>
        <a href="{{ route('peserta.profil') }}" class="text-decoration-none nav-link-custom {{ request()->routeIs('peserta.profil') ? 'active-nav' : '' }}">
            <i class="bi bi-person-fill fs-4 d-block"></i>
            <span class="small-font fw-semibold">Profil</span>
        </a>
    </div>
</nav>

<style>
    .nav-link-custom {
        color: #94a3b8;
        transition: all 0.2s ease;
        flex: 1;
    }
    .nav-link-custom:hover {
        color: #2563eb;
    }
    .active-nav {
        color: #2563eb !important;
    }
    .small-font {
        font-size: 0.72rem;
    }
</style>
