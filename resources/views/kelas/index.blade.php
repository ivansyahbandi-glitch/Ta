@extends('layouts.app-main')
@section('title', 'Data Kelas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0 fw-bold">Daftar Kelas</h6>
    <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Kelas
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>#</th><th>Nama Kelas</th><th>Wali Kelas</th><th>Tahun Ajaran</th><th>Jumlah Siswa</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($kelas as $i => $k)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $k->nama_kelas }}</strong></td>
                    <td>{{ $k->wali_kelas ?? '-' }}</td>
                    <td>{{ $k->tahun_ajaran }}</td>
                    <td><span class="badge bg-primary">{{ $k->siswa_count }}</span></td>
                    <td>
                        <a href="{{ route('admin.kelas.edit', $k) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.kelas.destroy', $k) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kelas ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada data kelas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
