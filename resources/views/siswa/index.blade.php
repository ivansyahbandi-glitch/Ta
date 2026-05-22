@extends('layouts.app-main')
@section('title', 'Data Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0 fw-bold">Daftar Siswa</h6>
    <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Siswa
    </a>
</div>

<!-- Filter -->
<div class="chart-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Filter Kelas</label>
            <select name="kelas_id" class="form-select form-select-sm">
                <option value="">Semua Kelas</option>
                @foreach($kelasList as $k)
                    <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Cari</label>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Nama atau NISN..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary btn-sm w-100"><i class="bi bi-search me-1"></i>Cari</button>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover table-mobile-cards">
            <thead><tr><th>#</th><th>NISN</th><th>Nama</th><th>Kelas</th><th>JK</th><th>Tgl Lahir</th><th>Orang Tua</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($siswa as $i => $s)
                <tr>
                    <td data-label="#">{{ $siswa->firstItem() + $i }}</td>
                    <td data-label="NISN"><code>{{ $s->nisn }}</code></td>
                    <td data-label="Nama"><strong>{{ $s->nama_lengkap }}</strong></td>
                    <td data-label="Kelas">{{ $s->kelas->nama_kelas }}</td>
                    <td data-label="JK">{{ $s->jenis_kelamin }}</td>
                    <td data-label="Tgl Lahir">{{ $s->tanggal_lahir->format('d/m/Y') }}</td>
                    <td data-label="Orang Tua">{{ $s->nama_ortu ?? '-' }}</td>
                    <td data-label="Aksi">
                        <a href="{{ route('admin.siswa.show', $s) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.siswa.edit', $s) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.siswa.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus siswa ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted">Belum ada data siswa</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $siswa->withQueryString()->links() }}
</div>
@endsection
