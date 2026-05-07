@extends('layouts.app-main')
@section('title', 'Katalog Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0 fw-bold">Katalog Menu Makanan</h6>
    <a href="{{ route('admin.menu.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Menu
    </a>
</div>
<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>#</th><th>Nama Menu</th><th>Komposisi</th><th>Kalori</th><th>Alergen</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($menus as $i => $m)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $m->nama_menu }}</strong><br><small class="text-muted">{{ Str::limit($m->deskripsi, 50) }}</small></td>
                    <td><small>{{ Str::limit($m->komposisi, 60) }}</small></td>
                    <td>{{ $m->kalori ? $m->kalori . ' kkal' : '-' }}</td>
                    <td>{!! $m->alergen ? '<span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle"></i> ' . $m->alergen . '</span>' : '-' !!}</td>
                    <td>
                        <a href="{{ route('admin.menu.edit', $m) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.menu.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus menu ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada data menu</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
