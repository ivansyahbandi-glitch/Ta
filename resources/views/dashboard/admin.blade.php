@extends('layouts.app-main')
@section('title', 'Dashboard Admin')

@section('content')
    <!-- Stat Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="number">{{ $totalSiswa }}</div>
                        <div class="label">Total Siswa</div>
                    </div>
                    <div class="icon" style="background:#e3f2fd;color:#1565c0;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="number">{{ $giziStats['baik'] }}</div>
                        <div class="label">Gizi Baik</div>
                    </div>
                    <div class="icon" style="background:#e8f5e9;color:#2e7d32;">
                        <i class="bi bi-emoji-smile-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="number">{{ $giziStats['kurang'] + $giziStats['buruk'] }}</div>
                        <div class="label">Gizi Kurang/Buruk</div>
                    </div>
                    <div class="icon" style="background:#fff3e0;color:#e65100;">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="number">{{ count($earlyWarnings) }}</div>
                        <div class="label">Early Warning</div>
                    </div>
                    <div class="icon" style="background:#ffebee;color:#c62828;">
                        <i class="bi bi-bell-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-8">
            <div class="chart-card">
                <h6><i class="bi bi-graph-up me-2"></i>Tren Status Gizi (6 Bulan Terakhir)</h6>
                <canvas id="trenGiziChart" height="120"></canvas>
            </div>
        </div>
        <div class="col-md-4">
            <div class="chart-card">
                <h6><i class="bi bi-pie-chart me-2"></i>Distribusi Status Gizi</h6>
                <canvas id="distribusiChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Early Warning Table -->
    @if (count($earlyWarnings) > 0)
        <div class="row g-4">
            <div class="col-12">
                <div class="table-card">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-exclamation-octagon text-danger me-2"></i>
                        Early Warning - Siswa Butuh Perhatian
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>BB Terakhir</th>
                                    <th>Perubahan BB</th>
                                    <th>Status Gizi</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($earlyWarnings as $warning)
                                    <tr>
                                        <td><strong>{{ $warning['siswa']->nama_lengkap }}</strong></td>
                                        <td>{{ $warning['siswa']->kelas->nama_kelas }}</td>
                                        <td>{{ $warning['bb_terakhir'] }} kg</td>
                                        <td>
                                            @if ($warning['tipe'] === 'bb_turun')
                                                <span class="text-danger"><i class="bi bi-arrow-down"></i>
                                                    -{{ $warning['penurunan'] }} kg</span>
                                            @elseif($warning['tipe'] === 'bb_naik')
                                                <span class="text-warning"><i class="bi bi-arrow-up"></i>
                                                    +{{ $warning['penurunan'] }} kg</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $badgeClass = match ($warning['status']) {
                                                    'Gizi Buruk' => 'bg-danger',
                                                    'Gizi Kurang' => 'bg-warning text-dark',
                                                    'Obesitas', 'Obesitas Berat' => 'bg-primary',
                                                    default => 'bg-secondary',
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">{{ $warning['status'] }}</span>
                                        </td>
                                        <td>
                                            @if ($warning['tipe'] === 'bb_turun')
                                                <small class="text-danger"><i class="bi bi-exclamation-circle"></i> BB turun
                                                    2x berturut-turut</small>
                                            @elseif($warning['tipe'] === 'bb_naik')
                                                <small class="text-warning"><i class="bi bi-exclamation-circle"></i> BB naik
                                                    signifikan (+{{ $warning['penurunan'] }} kg), risiko obesitas</small>
                                            @else
                                                @if(in_array($warning['status'], ['Obesitas', 'Obesitas Berat']))
                                                    <small class="text-warning"><i class="bi bi-exclamation-circle"></i> Status {{ $warning['status'] }}, perlu pengaturan pola makan</small>
                                                @elseif($warning['status'] === 'Gizi Buruk')
                                                    <small class="text-danger"><i class="bi bi-exclamation-triangle"></i> Status Gizi Buruk, perlu penanganan segera</small>
                                                @elseif($warning['status'] === 'Gizi Kurang')
                                                    <small class="text-danger"><i class="bi bi-exclamation-circle"></i> Status Gizi Kurang, perlu peningkatan asupan</small>
                                                @else
                                                    <small class="text-secondary"><i class="bi bi-info-circle"></i> Status gizi
                                                        perlu perhatian</small>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        // Tren Gizi Chart
        const trenData = @json($trenGizi);
        new Chart(document.getElementById('trenGiziChart'), {
            type: 'line',
            data: {
                labels: trenData.map(d => d.bulan),
                datasets: [{
                        label: 'Gizi Baik',
                        data: trenData.map(d => d.baik),
                        borderColor: '#4caf50',
                        backgroundColor: 'rgba(76,175,80,0.1)',
                        fill: true,
                        tension: 0.4,
                    },
                    {
                        label: 'Gizi Kurang',
                        data: trenData.map(d => d.kurang),
                        borderColor: '#ff9800',
                        backgroundColor: 'rgba(255,152,0,0.1)',
                        fill: true,
                        tension: 0.4,
                    },
                    {
                        label: 'Gizi Obesitas',
                        data: trenData.map(d => d.lebih),
                        borderColor: '#2196f3',
                        backgroundColor: 'rgba(33,150,243,0.1)',
                        fill: true,
                        tension: 0.4,
                    },
                    {
                        label: 'Gizi Buruk',
                        data: trenData.map(d => d.buruk),
                        borderColor: '#f44336',
                        backgroundColor: 'rgba(244,67,54,0.1)',
                        fill: true,
                        tension: 0.4,
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Distribusi Chart
        const giziStats = @json($giziStats);
        new Chart(document.getElementById('distribusiChart'), {
            type: 'doughnut',
            data: {
                labels: ['Gizi Baik', 'Gizi Kurang', 'Gizi Obesitas', 'Gizi Buruk'],
                datasets: [{
                    data: [giziStats.baik, giziStats.kurang, giziStats.lebih, giziStats.buruk],
                    backgroundColor: ['#4caf50', '#ff9800', '#2196f3', '#f44336'],
                    borderWidth: 2,
                    borderColor: '#fff',
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
@endpush
