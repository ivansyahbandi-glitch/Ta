@extends('layouts.app-main')
@section('title', 'Edit Pengukuran Fisik')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="chart-card">
            <h6 class="fw-bold mb-3"><i class="bi bi-pencil-square me-2"></i>Edit Pengukuran Fisik</h6>

            <div class="alert alert-light border mb-3">
                <strong>Siswa:</strong> {{ $pengukuran->siswa->nama_lengkap }}
                ({{ $pengukuran->siswa->jenis_kelamin }}) — Kelas {{ $pengukuran->siswa->kelas->nama_kelas }}
            </div>

            <form action="{{ route('admin.pengukuran.update', $pengukuran) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tanggal Ukur</label>
                        <input type="date" name="tgl_ukur" class="form-control form-control-sm"
                               value="{{ old('tgl_ukur', $pengukuran->tgl_ukur->format('Y-m-d')) }}" required>
                        @error('tgl_ukur') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tinggi Badan (cm)</label>
                        <input type="number" step="0.1" name="tinggi_badan" class="form-control form-control-sm"
                               value="{{ old('tinggi_badan', $pengukuran->tinggi_badan) }}" required id="tb">
                        @error('tinggi_badan') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Berat Badan (kg)</label>
                        <input type="number" step="0.1" name="berat_badan" class="form-control form-control-sm"
                               value="{{ old('berat_badan', $pengukuran->berat_badan) }}" required id="bb">
                        @error('berat_badan') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="alert alert-info py-2 mb-3" id="previewIMT">
                    <strong>Preview IMT:</strong> <span id="imtValue">{{ $pengukuran->imt }}</span>
                    | <strong>Status saat ini:</strong> {{ $pengukuran->status_gizi }}
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.pengukuran.index') }}" class="btn btn-secondary btn-sm">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const tb = document.getElementById('tb');
const bb = document.getElementById('bb');
const imtVal = document.getElementById('imtValue');

function calcIMT() {
    const t = parseFloat(tb.value);
    const b = parseFloat(bb.value);
    if (t > 0 && b > 0) {
        const imt = b / ((t / 100) * (t / 100));
        imtVal.textContent = imt.toFixed(2);
    }
}
tb.addEventListener('input', calcIMT);
bb.addEventListener('input', calcIMT);
</script>
@endpush
