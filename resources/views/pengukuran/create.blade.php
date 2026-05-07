@extends('layouts.app-main')
@section('title', 'Input Pengukuran Fisik')

@section('content')
@php $prefix = auth()->user()->role === 'admin' ? 'admin' : 'guru'; @endphp
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="chart-card">
            <h6 class="fw-bold mb-3"><i class="bi bi-rulers me-2"></i>Form Input Pengukuran Fisik</h6>
            <form action="{{ route($prefix . '.pengukuran.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Pilih Kelas</label>
                        <select id="kelas_id" class="form-select" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelasList as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Pilih Siswa</label>
                        <select name="siswa_id" id="siswa_id" class="form-select" required>
                            <option value="">-- Pilih Kelas Dulu --</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Tanggal Ukur</label>
                        <input type="date" name="tgl_ukur" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Tinggi Badan (cm)</label>
                        <input type="number" name="tinggi_badan" id="tinggi_badan" class="form-control" step="0.1" min="50" max="200" placeholder="Contoh: 120.5" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Berat Badan (kg)</label>
                        <input type="number" name="berat_badan" id="berat_badan" class="form-control" step="0.1" min="5" max="150" placeholder="Contoh: 25.0" required>
                    </div>
                </div>

                <!-- Preview IMT -->
                <div class="alert alert-info mb-3" id="imt-preview" style="display:none;">
                    <strong>Preview IMT:</strong> <span id="imt-value">-</span>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Simpan Pengukuran</button>
                    <a href="{{ route($prefix . '.pengukuran.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Load siswa berdasarkan kelas
document.getElementById('kelas_id').addEventListener('change', function() {
    const kelasId = this.value;
    const siswaSelect = document.getElementById('siswa_id');
    siswaSelect.innerHTML = '<option value="">Memuat...</option>';

    if (!kelasId) {
        siswaSelect.innerHTML = '<option value="">-- Pilih Kelas Dulu --</option>';
        return;
    }

    fetch(`{{ route('api.siswa-by-kelas') }}?kelas_id=${kelasId}`)
        .then(r => r.json())
        .then(data => {
            siswaSelect.innerHTML = '<option value="">-- Pilih Siswa --</option>';
            data.forEach(s => {
                siswaSelect.innerHTML += `<option value="${s.id}">${s.nama_lengkap} (${s.nisn})</option>`;
            });
        });
});

// Preview IMT
function calcIMT() {
    const tb = parseFloat(document.getElementById('tinggi_badan').value);
    const bb = parseFloat(document.getElementById('berat_badan').value);
    const preview = document.getElementById('imt-preview');
    const imtVal = document.getElementById('imt-value');

    if (tb > 0 && bb > 0) {
        const imt = (bb / ((tb/100) * (tb/100))).toFixed(2);
        imtVal.textContent = imt;
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
}
document.getElementById('tinggi_badan').addEventListener('input', calcIMT);
document.getElementById('berat_badan').addEventListener('input', calcIMT);
</script>
@endpush
