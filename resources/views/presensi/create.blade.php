@extends('layouts.app-main')
@section('title', 'Input Presensi Makan')

@section('content')
@php $prefix = auth()->user()->role === 'admin' ? 'admin' : 'guru'; @endphp
<div class="chart-card">
    <h6 class="fw-bold mb-3"><i class="bi bi-clipboard-check me-2"></i>Form Input Presensi Makan Harian</h6>

    @if($jadwalHariIni && $jadwalHariIni->menu)
    <div class="alert alert-info mb-3">
        <strong>Menu Hari Ini:</strong> {{ $jadwalHariIni->menu->nama_menu }}
        @if($jadwalHariIni->menu->alergen)
            <br><small class="text-danger"><i class="bi bi-exclamation-triangle"></i> Alergen: {{ $jadwalHariIni->menu->alergen }}</small>
        @endif
    </div>
    @endif

    <form action="{{ route($prefix . '.presensi.store') }}" method="POST">
        @csrf
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Pilih Kelas</label>
                <select id="kelas_id" name="kelas_id" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="button" id="btn-load" class="btn btn-primary"><i class="bi bi-arrow-repeat me-1"></i>Muat Siswa</button>
            </div>
        </div>

        <div id="siswa-list" style="display:none;">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Siswa</th>
                            <th>NISN</th>
                            <th>Status Makan</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="siswa-tbody"></tbody>
                </table>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i>Simpan Presensi</button>
                <a href="{{ route($prefix . '.presensi.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('btn-load').addEventListener('click', function() {
    const kelasId = document.getElementById('kelas_id').value;
    if (!kelasId) { alert('Pilih kelas terlebih dahulu!'); return; }

    fetch(`{{ route('api.siswa-by-kelas') }}?kelas_id=${kelasId}`)
        .then(r => r.json())
        .then(data => {
            const tbody = document.getElementById('siswa-tbody');
            tbody.innerHTML = '';
            data.forEach((s, i) => {
                tbody.innerHTML += `
                <tr>
                    <td>${i + 1}</td>
                    <td><strong>${s.nama_lengkap}</strong><input type="hidden" name="presensi[${i}][siswa_id]" value="${s.id}"></td>
                    <td><code>${s.nisn}</code></td>
                    <td>
                        <select name="presensi[${i}][status_makan]" class="form-select form-select-sm" required>
                            <option value="Habis">✅ Habis</option>
                            <option value="Sisa Sedikit">⚠️ Sisa Sedikit</option>
                            <option value="Sisa Banyak">🔴 Sisa Banyak</option>
                            <option value="Tidak Makan">❌ Tidak Makan</option>
                        </select>
                    </td>
                    <td><input type="text" name="presensi[${i}][keterangan]" class="form-control form-control-sm" placeholder="Opsional"></td>
                </tr>`;
            });
            document.getElementById('siswa-list').style.display = 'block';
        });
});
</script>
@endpush
