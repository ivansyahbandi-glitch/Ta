@extends('layouts.app-main')
@section('title', 'Tambah Jadwal Makan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="chart-card">
            <h6 class="fw-bold mb-3"><i class="bi bi-calendar-plus me-2"></i>Form Tambah Jadwal Makan</h6>
            @if($errors->any())<div class="alert alert-danger mb-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
            <form action="{{ route('admin.jadwal.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Waktu Makan</label>
                    <select name="waktu_makan" class="form-select" required>
                        <option value="siang" {{ old('waktu_makan') == 'siang' ? 'selected' : '' }}>Siang</option>
                        <option value="pagi" {{ old('waktu_makan') == 'pagi' ? 'selected' : '' }}>Pagi</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Menu</label>
                    <select name="menu_id" class="form-select" required>
                        <option value="">-- Pilih Menu --</option>
                        @foreach($menuList as $m)
                            <option value="{{ $m->id }}" {{ old('menu_id') == $m->id ? 'selected' : '' }}>
                                {{ $m->nama_menu }} {{ $m->kalori ? '(' . $m->kalori . ' kkal)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @if($menuList->isEmpty())
                        <small class="text-muted">Belum ada menu. <a href="{{ route('admin.menu.create') }}">Tambah menu dulu</a>.</small>
                    @endif
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Simpan</button>
                    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
