@extends('layouts.app-main')
@section('title', 'Detail Siswa')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="icon mx-auto mb-3" style="background:#e3f2fd;color:#1565c0;width:64px;height:64px;font-size:1.8rem;">
                <i class="bi bi-person-circle"></i>
            </div>
            <h5 class="fw-bold">{{ $siswa->nama_lengkap }}</h5>
            <p class="text-muted mb-1">NISN: {{ $siswa->nisn }}</p>
            <p class="text-muted mb-1">Kelas: {{ $siswa->kelas->nama_kelas }}</p>
            <p class="text-muted mb-1">JK: {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
            <p class="text-muted mb-1">{{ $siswa->usia_tahun }}</p>
            <p class="text-muted">Orang Tua: {{ $siswa->nama_ortu ?? '-' }}</p>
            @if($siswa->riwayatKesehatan && $siswa->riwayatKesehatan->alergi_makanan)
                <div class="alert alert-warning mt-2 p-2 small">
                    <i class="bi bi-exclamation-triangle me-1"></i>Alergi: {{ $siswa->riwayatKesehatan->alergi_makanan }}
                </div>
            @endif
            @if($siswa->riwayatKesehatan && $siswa->riwayatKesehatan->riwayat_penyakit)
                <div class="alert alert-info mt-1 p-2 small">
                    <i class="bi bi-clipboard2-pulse me-1"></i>Penyakit: {{ $siswa->riwayatKesehatan->riwayat_penyakit }}
                </div>
            @endif
            <a href="{{ route('admin.riwayat-kesehatan.create', $siswa) }}" class="btn btn-outline-primary btn-sm mt-2">
                <i class="bi bi-heart-pulse me-1"></i>Kelola Riwayat Kesehatan
            </a>
        </div>
    </div>
    <div class="col-md-8">
        <div class="table-card mb-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-rulers me-2"></i>Riwayat Pengukuran Fisik</h6>
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead><tr><th>Tanggal</th><th>TB (cm)</th><th>BB (kg)</th><th>IMT</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($siswa->pengukuranFisik as $p)
                        <tr>
                            <td>{{ $p->tgl_ukur->format('d/m/Y') }}</td>
                            <td>{{ $p->tinggi_badan }}</td>
                            <td>{{ $p->berat_badan }}</td>
                            <td>{{ $p->imt }}</td>
                            <td>
                                @php
                                    $badgeClass = match($p->status_gizi) {
                                        'Gizi Baik' => 'badge-gizi-baik',
                                        'Gizi Kurang', 'Gizi Kurang Ringan' => 'badge-gizi-kurang',
                                        'Gizi Buruk' => 'badge-gizi-buruk',
                                        default => 'badge-gizi-lebih',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $p->status_gizi }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-muted text-center">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="table-card">
            <h6 class="fw-bold mb-3"><i class="bi bi-clipboard-check me-2"></i>Riwayat Presensi Makan (30 Hari)</h6>
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead><tr><th>Tanggal</th><th>Status</th><th>Keterangan</th></tr></thead>
                    <tbody>
                        @forelse($siswa->presensiMakan as $pm)
                        <tr>
                            <td>{{ $pm->tanggal->format('d/m/Y') }}</td>
                            <td>
                                @php
                                    $color = match($pm->status_makan) {
                                        'Habis' => 'success', 'Sisa Sedikit' => 'warning',
                                        'Sisa Banyak' => 'danger', default => 'secondary',
                                    };
                                @endphp
                                <span class="badge bg-{{ $color }}">{{ $pm->status_makan }}</span>
                            </td>
                            <td>{{ $pm->keterangan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-muted text-center">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="mt-3">
    <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>
@endsection
