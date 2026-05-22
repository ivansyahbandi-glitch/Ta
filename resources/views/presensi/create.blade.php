@extends('layouts.app-main')
@section('title', 'Input Presensi Makan')

@section('content')
@php $prefix = auth()->user()->role === 'admin' ? 'admin' : 'guru'; @endphp
<div class="chart-card">
    <h6 class="fw-bold mb-3"><i class="bi bi-clipboard-check me-2"></i>Form Input Presensi Makan Harian</h6>

    <form action="{{ route($prefix . '.presensi.store') }}" method="POST">
        @csrf
        <div class="row mb-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Nama Menu <span class="text-danger">*</span></label>
                <input type="text" name="nama_menu" id="nama_menu" class="form-control" placeholder="Contoh: Nasi Ayam Geprek" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Alergen</label>
                <input type="text" name="alergen" id="input_alergen" class="form-control" placeholder="Telur, Kacang...">
                <small class="text-muted">Pisahkan dengan koma</small>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Pilih Kelas</label>
                <select id="kelas_id" name="kelas_id" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <button type="button" id="btn-load" class="btn btn-primary"><i class="bi bi-arrow-repeat me-1"></i>Muat Siswa</button>
        </div>

        <div id="alergi-warning" class="alert alert-danger" style="display:none;">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            <strong>Perhatian!</strong> Terdapat <span id="alergi-count">0</span> siswa yang memiliki alergi terhadap kandungan menu ini. Siswa ditandai dengan ikon <span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill"></i></span>
        </div>

        <div id="siswa-list" style="display:none;">
            <div class="table-responsive">
                <table class="table table-hover table-mobile-cards">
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
// Pecah alergen jadi array (pisah koma), lowercase
function parseAlergen(str) {
    if (!str) return [];
    return str.toLowerCase().split(/[,;\/]+/).map(s => s.trim()).filter(s => s.length > 0);
}

// Cek apakah alergi siswa cocok dengan alergen menu
function cekKecocokanAlergi(alergiSiswa, alergenMenu) {
    if (!alergiSiswa || alergenMenu.length === 0) return [];
    const alergiList = parseAlergen(alergiSiswa);
    const matched = [];
    alergiList.forEach(alergi => {
        alergenMenu.forEach(alergen => {
            if (alergi.includes(alergen) || alergen.includes(alergi)) {
                matched.push(alergi);
            }
        });
    });
    return [...new Set(matched)];
}

document.getElementById('btn-load').addEventListener('click', function() {
    const kelasId = document.getElementById('kelas_id').value;
    const namaMenu = document.getElementById('nama_menu').value;
    if (!kelasId) { alert('Pilih kelas terlebih dahulu!'); return; }
    if (!namaMenu) { alert('Isi nama menu terlebih dahulu!'); return; }

    // Ambil alergen dari input form
    const alergenInput = document.getElementById('input_alergen').value;
    const alergenMenu = parseAlergen(alergenInput);

    fetch(`{{ route('api.siswa-by-kelas') }}?kelas_id=${kelasId}`)
        .then(r => r.json())
        .then(data => {
            const tbody = document.getElementById('siswa-tbody');
            tbody.innerHTML = '';
            let jumlahAlergi = 0;

            data.forEach((s, i) => {
                const matched = cekKecocokanAlergi(s.alergi_makanan, alergenMenu);
                const hasWarning = matched.length > 0;
                if (hasWarning) jumlahAlergi++;

                const warningBadge = hasWarning
                    ? `<span class="badge bg-danger ms-1" title="Alergi: ${matched.join(', ')}"><i class="bi bi-exclamation-triangle-fill"></i> ${matched.join(', ')}</span>`
                    : '';

                const rowClass = hasWarning ? 'style="background:#fff3cd;"' : '';

                tbody.innerHTML += `
                <tr ${rowClass}>
                    <td data-label="#">${i + 1}</td>
                    <td data-label="Nama">
                        <strong>${s.nama_lengkap}</strong>${warningBadge}
                        <input type="hidden" name="presensi[${i}][siswa_id]" value="${s.id}">
                    </td>
                    <td data-label="NISN"><code>${s.nisn}</code></td>
                    <td data-label="Status">
                        <select name="presensi[${i}][status_makan]" class="form-select form-select-sm" required>
                            <option value="Habis">✅ Habis</option>
                            <option value="Sisa Sedikit">⚠️ Sisa Sedikit</option>
                            <option value="Sisa Banyak">🔴 Sisa Banyak</option>
                            <option value="Tidak Makan" ${hasWarning ? 'selected' : ''}>❌ Tidak Makan</option>
                        </select>
                    </td>
                    <td data-label="Keterangan"><input type="text" name="presensi[${i}][keterangan]" class="form-control form-control-sm" placeholder="Opsional" value="${hasWarning ? 'Alergi: ' + matched.join(', ') : ''}"></td>
                </tr>`;
            });

            // Tampilkan peringatan jika ada siswa alergi
            if (jumlahAlergi > 0 && alergenMenu.length > 0) {
                document.getElementById('alergi-count').textContent = jumlahAlergi;
                document.getElementById('alergi-warning').style.display = 'block';
            } else {
                document.getElementById('alergi-warning').style.display = 'none';
            }

            document.getElementById('siswa-list').style.display = 'block';
        });
});
</script>
@endpush
