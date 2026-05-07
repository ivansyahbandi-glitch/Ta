@extends('layouts.app-main')
@section('title', 'Dashboard Guru')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="number">{{ $kelasList->sum('siswa_count') }}</div>
                    <div class="label">Total Siswa</div>
                </div>
                <div class="icon" style="background:#e3f2fd;color:#1565c0;">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="number">{{ $kelasList->count() }}</div>
                    <div class="label">Total Kelas</div>
                </div>
                <div class="icon" style="background:#f3e5f5;color:#7b1fa2;">
                    <i class="bi bi-building"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="number">{{ $presensiHariIni }}</div>
                    <div class="label">Presensi Hari Ini</div>
                </div>
                <div class="icon" style="background:#e8f5e9;color:#2e7d32;">
                    <i class="bi bi-clipboard-check"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="chart-card text-center p-4">
            <i class="bi bi-rulers" style="font-size:3rem;color:#1565c0;"></i>
            <h5 class="mt-3 fw-bold">Input Pengukuran Fisik</h5>
            <p class="text-muted">Catat tinggi badan dan berat badan siswa</p>
            @php
                $prefix = auth()->user()->role === 'admin' ? 'admin' : 'guru';
            @endphp
            <a href="{{ route($prefix . '.pengukuran.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Mulai Input
            </a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="chart-card text-center p-4">
            <i class="bi bi-clipboard-check" style="font-size:3rem;color:#2e7d32;"></i>
            <h5 class="mt-3 fw-bold">Input Presensi Makan</h5>
            <p class="text-muted">Catat presensi makan harian siswa</p>
            <a href="{{ route($prefix . '.presensi.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle me-1"></i> Mulai Input
            </a>
        </div>
    </div>
</div>

<!-- Daftar Kelas -->
<div class="table-card">
    <h6 class="fw-bold mb-3"><i class="bi bi-building me-2"></i>Daftar Kelas</h6>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Kelas</th>
                    <th>Wali Kelas</th>
                    <th>Jumlah Siswa</th>
                    <th>Tahun Ajaran</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kelasList as $kelas)
                <tr>
                    <td><strong>{{ $kelas->nama_kelas }}</strong></td>
                    <td>{{ $kelas->wali_kelas ?? '-' }}</td>
                    <td><span class="badge bg-primary">{{ $kelas->siswa_count }} siswa</span></td>
                    <td>{{ $kelas->tahun_ajaran }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
