@extends('layouts.app-main')
@section('title', 'Laporan')

@section('content')
@php $prefix = auth()->user()->role === 'admin' ? 'admin' : 'guru'; @endphp

<div class="row g-4 mb-4">
    {{-- Card: Laporan Status Gizi --}}
    <div class="col-md-4">
        <div class="chart-card h-100">
            <div class="text-center mb-3">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:64px;height:64px;background:linear-gradient(135deg,#e8f5e9,#c8e6c9);">
                    <i class="bi bi-clipboard2-pulse" style="font-size:1.6rem;color:#2e7d32;"></i>
                </div>
                <h6 class="fw-bold mb-1">Laporan Status Gizi</h6>
                <p class="text-muted small mb-0">Status gizi per kelas (TB, BB, IMT)</p>
            </div>
            <form action="{{ route($prefix . '.laporan.status-gizi') }}" method="GET">
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Pilih Kelas</label>
                    <select name="kelas_id" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Bulan</label>
                    <input type="month" name="bulan" class="form-control form-control-sm" value="{{ date('Y-m') }}" required>
                </div>
                <button class="btn btn-success btn-sm w-100">
                    <i class="bi bi-printer me-1"></i> Cetak Laporan
                </button>
            </form>
        </div>
    </div>

    {{-- Card: Rekapitulasi Gizi --}}
    @if(auth()->user()->isAdmin())
    <div class="col-md-4">
        <div class="chart-card h-100">
            <div class="text-center mb-3">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:64px;height:64px;background:linear-gradient(135deg,#e3f2fd,#bbdefb);">
                    <i class="bi bi-bar-chart-line" style="font-size:1.6rem;color:#1565c0;"></i>
                </div>
                <h6 class="fw-bold mb-1">Rekapitulasi Gizi</h6>
                <p class="text-muted small mb-0">Ringkasan status gizi seluruh sekolah</p>
            </div>
            <form action="{{ route($prefix . '.laporan.rekap-gizi') }}" method="GET">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Bulan</label>
                    <input type="month" name="bulan" class="form-control form-control-sm" value="{{ date('Y-m') }}" required>
                </div>
                <button class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-printer me-1"></i> Cetak Rekapitulasi
                </button>
            </form>
        </div>
    </div>
    @endif

    {{-- Card: Laporan Presensi Makan --}}
    <div class="col-md-4">
        <div class="chart-card h-100">
            <div class="text-center mb-3">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:64px;height:64px;background:linear-gradient(135deg,#fff3e0,#ffe0b2);">
                    <i class="bi bi-cup-hot" style="font-size:1.6rem;color:#e65100;"></i>
                </div>
                <h6 class="fw-bold mb-1">Laporan Presensi Makan</h6>
                <p class="text-muted small mb-0">Rekapitulasi presensi makan per kelas</p>
            </div>
            <form action="{{ route($prefix . '.laporan.presensi-makan') }}" method="GET">
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Pilih Kelas</label>
                    <select name="kelas_id" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Bulan</label>
                    <input type="month" name="bulan" class="form-control form-control-sm" value="{{ date('Y-m') }}" required>
                </div>
                <button class="btn btn-warning btn-sm w-100 text-dark">
                    <i class="bi bi-printer me-1"></i> Cetak Laporan
                </button>
            </form>
        </div>
    </div>

    {{-- Card: Riwayat Presensi Per Siswa --}}
    <div class="col-md-4">
        <div class="chart-card h-100">
            <div class="text-center mb-3">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:64px;height:64px;background:linear-gradient(135deg,#f3e5f5,#e1bee7);">
                    <i class="bi bi-person-lines-fill" style="font-size:1.6rem;color:#7b1fa2;"></i>
                </div>
                <h6 class="fw-bold mb-1">Riwayat Presensi Siswa</h6>
                <p class="text-muted small mb-0">Detail presensi harian per siswa (grid)</p>
            </div>
            <form action="{{ route($prefix . '.laporan.riwayat-presensi-siswa') }}" method="GET">
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Pilih Kelas</label>
                    <select name="kelas_id" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Bulan</label>
                    <input type="month" name="bulan" class="form-control form-control-sm" value="{{ date('Y-m') }}" required>
                </div>
                <button class="btn btn-sm w-100 text-white" style="background:#7b1fa2;">
                    <i class="bi bi-printer me-1"></i> Cetak Riwayat
                </button>
            </form>
        </div>
    </div>

    {{-- Card: Rekap Presensi Seluruh Kelas --}}
    <div class="col-md-4">
        <div class="chart-card h-100">
            <div class="text-center mb-3">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:64px;height:64px;background:linear-gradient(135deg,#e0f2f1,#b2dfdb);">
                    <i class="bi bi-clipboard2-data" style="font-size:1.6rem;color:#00695c;"></i>
                </div>
                <h6 class="fw-bold mb-1">Rekap Presensi Seluruh Kelas</h6>
                <p class="text-muted small mb-0">Ringkasan presensi makan semua kelas</p>
            </div>
            <form action="{{ route($prefix . '.laporan.rekap-presensi') }}" method="GET">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Bulan</label>
                    <input type="month" name="bulan" class="form-control form-control-sm" value="{{ date('Y-m') }}" required>
                </div>
                <button class="btn btn-sm w-100 text-white" style="background:#00695c;">
                    <i class="bi bi-printer me-1"></i> Cetak Rekapitulasi
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
