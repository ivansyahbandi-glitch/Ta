@extends('layouts.app-main')
@section('title', 'Presensi Makan')

@section('content')
@php $prefix = auth()->user()->role === 'admin' ? 'admin' : 'guru'; @endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0 fw-bold">Riwayat Presensi Makan</h6>
    <a href="{{ route($prefix . '.presensi.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Input Presensi
    </a>
</div>

<div class="chart-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Tanggal</label>
            <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal') }}">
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
        <div class="col-md-2">
            <button class="btn btn-primary btn-sm w-100"><i class="bi bi-filter me-1"></i>Filter</button>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Tanggal</th><th>Siswa</th><th>Kelas</th><th>Status Makan</th><th>Keterangan</th><th>Pencatat</th>@if(auth()->user()->isAdmin())<th style="width:120px;">Aksi</th>@endif</tr></thead>
            <tbody>
                @forelse($presensi as $p)
                <tr>
                    <td>{{ $p->tanggal->format('d/m/Y') }}</td>
                    <td><strong>{{ $p->siswa->nama_lengkap }}</strong></td>
                    <td>{{ $p->siswa->kelas->nama_kelas }}</td>
                    <td>
                        @php
                            $color = match($p->status_makan) {
                                'Habis' => 'success', 'Sisa Sedikit' => 'warning',
                                'Sisa Banyak' => 'danger', default => 'secondary',
                            };
                        @endphp
                        <span class="badge bg-{{ $color }}">{{ $p->status_makan }}</span>
                    </td>
                    <td>{{ $p->keterangan ?? '-' }}</td>
                    <td>{{ $p->recorder?->name ?? '-' }}</td>
                    @if(auth()->user()->isAdmin())
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.presensi.edit', $p) }}" class="btn btn-outline-primary btn-sm" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('admin.presensi.destroy', $p) }}" method="POST" onsubmit="return confirm('Yakin hapus data presensi ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="text-center text-muted">Belum ada data presensi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $presensi->withQueryString()->links() }}
</div>
@endsection
