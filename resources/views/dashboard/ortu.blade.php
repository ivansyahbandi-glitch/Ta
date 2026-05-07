@extends('layouts.app-main')
@section('title', 'Dashboard Orang Tua')

@section('content')
@if($siswa)
<!-- Profil Anak -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="icon mx-auto mb-3" style="background:#e3f2fd;color:#1565c0;width:64px;height:64px;font-size:1.8rem;">
                <i class="bi bi-person-circle"></i>
            </div>
            <h5 class="fw-bold">{{ $siswa->nama_lengkap }}</h5>
            <p class="text-muted mb-1">NISN: {{ $siswa->nisn }}</p>
            <p class="text-muted mb-1">Kelas: {{ $siswa->kelas->nama_kelas }}</p>
            <p class="text-muted">{{ $siswa->usia_tahun }}</p>
        </div>
    </div>
    <div class="col-md-8">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="label">Berat Badan</div>
                    <div class="number">{{ $pengukuranTerakhir?->berat_badan ?? '-' }} <small class="text-muted fs-6">kg</small></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="label">Tinggi Badan</div>
                    <div class="number">{{ $pengukuranTerakhir?->tinggi_badan ?? '-' }} <small class="text-muted fs-6">cm</small></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="label">IMT</div>
                    <div class="number">{{ $pengukuranTerakhir?->imt ?? '-' }}</div>
                </div>
            </div>
            <div class="col-12">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="label">Status Gizi Terakhir</div>
                            <div class="mt-1">
                                @php
                                    $status = $pengukuranTerakhir?->status_gizi ?? 'Belum ada data';
                                    $badgeClass = match($status) {
                                        'Gizi Baik' => 'badge-gizi-baik',
                                        'Gizi Kurang', 'Gizi Kurang Ringan' => 'badge-gizi-kurang',
                                        'Gizi Buruk' => 'badge-gizi-buruk',
                                        default => 'badge-gizi-lebih',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }} fs-6 px-3 py-2">{{ $status }}</span>
                            </div>
                        </div>
                        <div class="text-muted">
                            <small>Tanggal ukur: {{ $pengukuranTerakhir?->tgl_ukur?->format('d M Y') ?? '-' }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Pertumbuhan -->
@if($dataGrafik && $dataGrafik->count() > 0)
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="chart-card">
            <h6><i class="bi bi-graph-up me-2"></i>Grafik Berat Badan</h6>
            <canvas id="chartBB" height="150"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="chart-card">
            <h6><i class="bi bi-graph-up me-2"></i>Grafik Tinggi Badan</h6>
            <canvas id="chartTB" height="150"></canvas>
        </div>
    </div>
</div>
@endif

<!-- Riwayat Presensi Makan -->
<div class="table-card">
    <h6 class="fw-bold mb-3"><i class="bi bi-clipboard-check me-2"></i>Presensi Makan Terakhir</h6>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Status Makan</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswa->presensiMakan as $presensi)
                <tr>
                    <td>{{ $presensi->tanggal->format('d M Y') }}</td>
                    <td>
                        @php
                            $color = match($presensi->status_makan) {
                                'Habis' => 'success',
                                'Sisa Sedikit' => 'warning',
                                'Sisa Banyak' => 'danger',
                                'Tidak Makan' => 'secondary',
                                default => 'primary',
                            };
                        @endphp
                        <span class="badge bg-{{ $color }}">{{ $presensi->status_makan }}</span>
                    </td>
                    <td>{{ $presensi->keterangan ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center text-muted">Belum ada data presensi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@else
<div class="text-center p-5">
    <i class="bi bi-info-circle" style="font-size:4rem;color:#999;"></i>
    <h5 class="mt-3 text-muted">Data anak belum tersedia</h5>
    <p class="text-muted">Hubungi admin sekolah untuk menghubungkan akun Anda dengan data siswa.</p>
</div>
@endif
@endsection

@push('scripts')
@if($dataGrafik && $dataGrafik->count() > 0)
<script>
const grafik = @json($dataGrafik);
const labels = grafik.map(d => d.bulan);

new Chart(document.getElementById('chartBB'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Berat Badan (kg)',
            data: grafik.map(d => d.bb),
            borderColor: '#ff9800',
            backgroundColor: 'rgba(255,152,0,0.1)',
            fill: true, tension: 0.4, pointRadius: 5,
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});

new Chart(document.getElementById('chartTB'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Tinggi Badan (cm)',
            data: grafik.map(d => d.tb),
            borderColor: '#4caf50',
            backgroundColor: 'rgba(76,175,80,0.1)',
            fill: true, tension: 0.4, pointRadius: 5,
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});
</script>
@endif
@endpush
