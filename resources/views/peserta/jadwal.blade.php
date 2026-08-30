@extends('layouts.peserta')

@section('title', 'Jadwal PKL - Absensi PKL')

@section('peserta_content')
<div class="container px-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-calendar-week-fill text-primary me-2"></i> Jadwal Kerja PKL</h5>
    </div>

    <div class="card card-custom p-3 mb-4 shadow-sm">
        <p class="text-muted small mb-0">Berikut adalah jadwal jam masuk dan jam pulang pelaksanaan Praktik Kerja Lapangan. Hari berjalan diberi tanda sorot (highlight).</p>
    </div>

    <div class="d-flex flex-column gap-2 mb-4">
        @foreach($schedules as $sch)
            @php
                $isCurrentDay = ($sch->day === $currentDayName);
            @endphp
            <div class="card card-custom p-3 shadow-sm border-2 {{ $isCurrentDay ? 'border-primary bg-primary-subtle' : '' }}">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h6 class="fw-bold mb-0 {{ $isCurrentDay ? 'text-primary fs-5' : 'text-dark' }}">{{ $sch->day }}</h6>
                            @if($isCurrentDay)
                                <span class="badge bg-primary text-white rounded-pill px-2 py-1 small">Hari Ini</span>
                            @endif
                        </div>
                        <small class="text-muted">{{ $sch->description ?? ($sch->active ? 'Hari Kerja' : 'Libur / Nonaktif') }}</small>
                    </div>

                    <div class="text-end">
                        @if($sch->active)
                            <span class="fw-extrabold fs-6 {{ $isCurrentDay ? 'text-primary' : 'text-dark' }}">
                                {{ \Carbon\Carbon::parse($sch->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($sch->end_time)->format('H:i') }} WIB
                            </span>
                        @else
                            <span class="badge bg-secondary rounded-pill">Libur</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
