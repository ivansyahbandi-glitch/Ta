<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengukuranFisik extends Model
{
    protected $table = 'pengukuran_fisik';

    protected $fillable = [
        'siswa_id',
        'tgl_ukur',
        'tinggi_badan',
        'berat_badan',
        'imt',
        'status_gizi',
        'z_score',
        'recorded_by',
    ];

    protected $casts = [
        'tgl_ukur' => 'date',
        'tinggi_badan' => 'decimal:2',
        'berat_badan' => 'decimal:2',
        'imt' => 'decimal:2',
        'z_score' => 'decimal:2',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Hitung IMT = berat / (tinggi/100)^2
     */
    public static function hitungIMT(float $beratBadan, float $tinggiBadan): float
    {
        $tinggiMeter = $tinggiBadan / 100;
        return round($beratBadan / ($tinggiMeter * $tinggiMeter), 2);
    }
}
