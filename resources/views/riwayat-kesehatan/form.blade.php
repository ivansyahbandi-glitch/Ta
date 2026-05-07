@extends('layouts.app-main')
@section('title', 'Riwayat Kesehatan - ' . $siswa->nama_lengkap)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="chart-card">
            <h6 class="fw-bold mb-3"><i class="bi bi-heart-pulse me-2"></i>Riwayat Kesehatan - {{ $siswa->nama_lengkap }}</h6>
            <p class="text-muted mb-3">NISN: {{ $siswa->nisn }} | Kelas: {{ $siswa->kelas->nama_kelas ?? '-' }}</p>

            @if($errors->any())<div class="alert alert-danger mb-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

            <form action="{{ route('admin.riwayat-kesehatan.store', $siswa) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold"><i class="bi bi-exclamation-triangle text-warning me-1"></i>Alergi Makanan</label>
                    <textarea name="alergi_makanan" class="form-control" rows="2" placeholder="Contoh: Kacang, Susu Sapi, Telur">{{ old('alergi_makanan', $riwayat->alergi_makanan ?? '') }}</textarea>
                    <small class="text-muted">Pisahkan dengan koma jika lebih dari satu</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold"><i class="bi bi-clipboard2-pulse text-danger me-1"></i>Riwayat Penyakit</label>
                    <textarea name="riwayat_penyakit" class="form-control" rows="2" placeholder="Contoh: Asma ringan, diabetes">{{ old('riwayat_penyakit', $riwayat->riwayat_penyakit ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold"><i class="bi bi-chat-text text-info me-1"></i>Catatan Khusus</label>
                    <textarea name="catatan_khusus" class="form-control" rows="2" placeholder="Catatan kesehatan lainnya">{{ old('catatan_khusus', $riwayat->catatan_khusus ?? '') }}</textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Simpan</button>
                    <a href="{{ route('admin.siswa.show', $siswa) }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
