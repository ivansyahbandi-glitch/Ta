@extends('layouts.app-main')
@section('title', 'Edit Presensi Makan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="chart-card">
            <h6 class="fw-bold mb-3"><i class="bi bi-pencil-square me-2"></i>Edit Presensi Makan</h6>

            <div class="alert alert-light border mb-3">
                <strong>Siswa:</strong> {{ $presensi->siswa->nama_lengkap }}
                — Kelas {{ $presensi->siswa->kelas->nama_kelas }}
            </div>

            <form action="{{ route('admin.presensi.update', $presensi) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control form-control-sm"
                           value="{{ old('tanggal', $presensi->tanggal->format('Y-m-d')) }}" required>
                    @error('tanggal') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Status Makan</label>
                    <select name="status_makan" class="form-select form-select-sm" required>
                        @foreach(['Habis', 'Sisa Sedikit', 'Sisa Banyak', 'Tidak Makan'] as $status)
                            <option value="{{ $status }}" {{ old('status_makan', $presensi->status_makan) === $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                    @error('status_makan') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Keterangan (Opsional)</label>
                    <input type="text" name="keterangan" class="form-control form-control-sm"
                           value="{{ old('keterangan', $presensi->keterangan) }}" placeholder="Keterangan tambahan...">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.presensi.index') }}" class="btn btn-secondary btn-sm">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
