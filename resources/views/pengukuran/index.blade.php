@extends('layouts.app-main')
@section('title', 'Data Pengukuran Fisik')

@section('content')
@php $prefix = auth()->user()->role === 'admin' ? 'admin' : 'guru'; @endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0 fw-bold">Pengukuran Fisik — {{ $bulan ? \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') : 'Semua Bulan' }}</h6>
    <a href="{{ route($prefix . '.pengukuran.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Input Pengukuran
    </a>
</div>

<div class="chart-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Bulan</label>
            <input type="month" name="bulan" class="form-control form-control-sm" value="{{ $bulan ?? '' }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Kelas</label>
            <select name="kelas_id" class="form-select form-select-sm">
                <option value="">Semua Kelas</option>
                @foreach($kelasList as $k)
                    <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Cari Nama / NISN</label>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Ketik nama atau NISN..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary btn-sm flex-fill"><i class="bi bi-search me-1"></i>Cari</button>
            <a href="{{ route($prefix . '.pengukuran.index') }}" class="btn btn-outline-secondary btn-sm flex-fill"><i class="bi bi-x-circle me-1"></i>Reset</a>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover table-mobile-cards">
            <thead><tr><th>Tanggal</th><th>Siswa</th><th>Kelas</th><th>TB (cm)</th><th>BB (kg)</th><th>IMT</th><th>Status Gizi</th><th>Pencatat</th>@if(auth()->user()->isAdmin())<th style="width:120px;">Aksi</th>@endif</tr></thead>
            <tbody>
                @forelse($pengukuran as $p)
                <tr>
                    <td data-label="Tanggal">{{ $p->tgl_ukur->format('d/m/Y') }}</td>
                    <td data-label="Siswa"><strong>{{ $p->siswa->nama_lengkap }}</strong></td>
                    <td data-label="Kelas">{{ $p->siswa->kelas->nama_kelas }}</td>
                    <td data-label="TB (cm)">{{ $p->tinggi_badan }}</td>
                    <td data-label="BB (kg)">{{ $p->berat_badan }}</td>
                    <td data-label="IMT">{{ $p->imt }}</td>
                    <td data-label="Status Gizi">
                        @php
                            $badgeClass = match($p->status_gizi) {
                                'Gizi Baik' => 'badge-gizi-baik',
                                'Gizi Kurang', 'Gizi Kurang Ringan' => 'badge-gizi-kurang',
                                'Gizi Buruk' => 'badge-gizi-buruk',
                                default => 'badge-gizi-lebih',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $p->status_gizi }}</span>
                    </td>
                    <td data-label="Pencatat">{{ $p->recorder?->name ?? '-' }}</td>
                    @if(auth()->user()->isAdmin())
                    <td data-label="Aksi">
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.pengukuran.edit', $p) }}" class="btn btn-outline-primary btn-sm" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('admin.pengukuran.destroy', $p) }}" method="POST" onsubmit="return confirm('Yakin hapus data pengukuran ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="{{ auth()->user()->isAdmin() ? 9 : 8 }}" class="text-center text-muted">Belum ada data pengukuran</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-3">
        <small class="text-muted">Menampilkan {{ $pengukuran->firstItem() ?? 0 }} - {{ $pengukuran->lastItem() ?? 0 }} dari {{ $pengukuran->total() }} data</small>
        {{ $pengukuran->withQueryString()->links() }}
    </div>
</div>
@endsection
