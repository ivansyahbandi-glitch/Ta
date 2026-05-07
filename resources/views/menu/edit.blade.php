@extends('layouts.app-main')
@section('title', 'Edit Menu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="chart-card">
            <h6 class="fw-bold mb-3"><i class="bi bi-pencil me-2"></i>Edit Menu - {{ $menu->nama_menu }}</h6>
            @if($errors->any())<div class="alert alert-danger mb-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
            <form action="{{ route('admin.menu.update', $menu) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Menu</label>
                    <input type="text" name="nama_menu" class="form-control" value="{{ old('nama_menu', $menu->nama_menu) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="2">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Komposisi / Bahan</label>
                    <textarea name="komposisi" class="form-control" rows="2">{{ old('komposisi', $menu->komposisi) }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kalori (kkal)</label>
                        <input type="number" name="kalori" class="form-control" step="0.01" min="0" value="{{ old('kalori', $menu->kalori) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Alergen</label>
                        <input type="text" name="alergen" class="form-control" value="{{ old('alergen', $menu->alergen) }}">
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Update</button>
                    <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
