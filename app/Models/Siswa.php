<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'kelas_id',
        'nisn',
        'nama_lengkap',
        'tanggal_lahir',
        'jenis_kelamin',
        'nama_ortu',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function pengukuranFisik(): HasMany
    {
        return $this->hasMany(PengukuranFisik::class);
    }

    public function pengukuranTerakhir(): HasOne
    {
        return $this->hasOne(PengukuranFisik::class)->latestOfMany('tgl_ukur');
    }

    public function presensiMakan(): HasMany
    {
        return $this->hasMany(PresensiMakan::class);
    }

    public function riwayatKesehatan(): HasOne
    {
        return $this->hasOne(RiwayatKesehatan::class);
    }

    public function getUsiaInBulan(): int
    {
        return $this->tanggal_lahir->diffInMonths(Carbon::now());
    }

    public function getUsiaTahunAttribute(): string
    {
        $years = (int) $this->tanggal_lahir->diffInYears(Carbon::now());
        $months = (int) $this->tanggal_lahir->diffInMonths(Carbon::now()) % 12;
        return "{$years} tahun {$months} bulan";
    }
}
