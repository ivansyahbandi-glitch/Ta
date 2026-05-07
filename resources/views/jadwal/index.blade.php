@extends('layouts.app-main')
@section('title', 'Jadwal Makan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0 fw-bold">Jadwal Makan Mingguan</h6>
    <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Jadwal
    </a>
</div>

<div class="chart-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Minggu (pilih tanggal)</label>
            <input type="date" name="minggu" class="form-control form-control-sm" value="{{ request('minggu', date('Y-m-d')) }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary btn-sm w-100"><i class="bi bi-filter me-1"></i>Filter</button>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Hari</th><th>Tanggal</th><th>Waktu</th><th>Menu</th><th>Kalori</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($jadwal as $j)
                <tr>
                    <td><strong>{{ $j->tanggal->translatedFormat('l') }}</strong></td>
                    <td>{{ $j->tanggal->format('d/m/Y') }}</td>
                    <td><span class="badge bg-{{ $j->waktu_makan === 'pagi' ? 'info' : 'success' }}">{{ ucfirst($j->waktu_makan) }}</span></td>
                    <td>{{ $j->menu->nama_menu ?? '-' }}</td>
                    <td>{{ $j->menu->kalori ? $j->menu->kalori . ' kkal' : '-' }}</td>
                    <td>
                        <form action="{{ route('admin.jadwal.destroy', $j) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada jadwal untuk minggu ini</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
