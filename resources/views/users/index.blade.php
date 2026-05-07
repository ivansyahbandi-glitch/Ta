@extends('layouts.app-main')
@section('title', 'Manajemen User')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0 fw-bold">Manajemen User</h6>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah User
    </a>
</div>

<div class="chart-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Role</label>
            <select name="role" class="form-select form-select-sm">
                <option value="">Semua</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="guru" {{ request('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                <option value="ortu" {{ request('role') == 'ortu' ? 'selected' : '' }}>Orang Tua</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Cari</label>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Nama atau email..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary btn-sm w-100"><i class="bi bi-search me-1"></i>Cari</button>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Role</th><th>Terdaftar</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($users as $i => $u)
                <tr>
                    <td>{{ $users->firstItem() + $i }}</td>
                    <td><strong>{{ $u->name }}</strong></td>
                    <td>{{ $u->email }}</td>
                    <td>
                        @php
                            $color = match($u->role) {
                                'admin' => 'danger', 'guru' => 'primary', 'ortu' => 'success', default => 'secondary',
                            };
                        @endphp
                        <span class="badge bg-{{ $color }}">{{ ucfirst($u->role) }}</span>
                    </td>
                    <td>{{ $u->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        @if($u->id !== auth()->id())
                        <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user {{ $u->name }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada user</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $users->withQueryString()->links() }}
</div>
@endsection
