@extends('layouts.admin')

@section('title', 'Data Peserta PKL - Admin Absensi PKL')

@section('admin_content')
<div class="container-fluid p-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1"><i class="bi bi-people-fill text-primary me-2"></i> Kelola Data Peserta PKL</h4>
            <p class="text-muted small mb-0">Daftar seluruh siswa/mahasiswa peserta Praktik Kerja Lapangan.</p>
        </div>
        <a href="{{ route('admin.peserta.create') }}" class="btn btn-primary rounded-3 fw-semibold">
            <i class="bi bi-plus-lg me-1"></i> Tambah Peserta Baru
        </a>
    </div>

    <!-- Filter & Search Card -->
    <div class="card card-custom p-3 mb-4 shadow-sm">
        <form method="GET" action="{{ route('admin.peserta.index') }}" class="row g-2">
            <div class="col-12 col-md-6 col-lg-8">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="Cari nama, email, ID peserta, atau sekolah..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <select name="status" class="form-select bg-light" onchange="this.form.submit()">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <button type="submit" class="btn btn-secondary w-100 fw-semibold">Filter</button>
            </div>
        </form>
    </div>

    <!-- Data Table Card -->
    <div class="card card-custom p-4 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Peserta</th>
                        <th>ID Peserta</th>
                        <th>Sekolah / Instansi</th>
                        <th>Jurusan / Kelas</th>
                        <th>Kontak / HP</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($participants as $index => $p)
                        <tr>
                            <td>{{ $participants->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($p->photo)
                                        <img src="{{ asset('storage/' . $p->photo) }}" class="rounded-circle border" style="width: 40px; height: 40px; object-fit: cover;">
                                    @else
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                                            {{ substr($p->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark">{{ $p->name }}</div>
                                        <small class="text-muted">{{ $p->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border fw-bold">{{ $p->participant_id ?? '-' }}</span></td>
                            <td>{{ $p->school ?? '-' }}</td>
                            <td>
                                <div class="small fw-semibold">{{ $p->major ?? '-' }}</div>
                                <small class="text-muted">{{ $p->class_name ?? '-' }}</small>
                            </td>
                            <td>{{ $p->phone ?? '-' }}</td>
                            <td>
                                <form action="{{ route('admin.peserta.status', $p->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $p->status === 'active' ? 'btn-success' : 'btn-secondary' }} rounded-pill px-3 py-1" onclick="return confirm('Ubah status akun peserta ini?')">
                                        {{ $p->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.peserta.edit', $p->id) }}" class="btn btn-outline-primary btn-sm rounded-3" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form action="{{ route('admin.peserta.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peserta ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-3" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-people display-4 d-block mb-2 text-secondary"></i>
                                <h5>Tidak Ada Data Peserta</h5>
                                <p class="small mb-0">Belum ada data peserta yang sesuai dengan kriteria filter pencarian.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 d-flex justify-content-end">
            {{ $participants->links() }}
        </div>
    </div>
</div>
@endsection
