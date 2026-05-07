<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandarGizi extends Model
{
    protected $table = 'standar_gizi';

    protected $fillable = [
        'jenis_kelamin',
        'usia_bulan',
        'median',
        'minus1sd',
        'minus2sd',
        'minus3sd',
        'plus1sd',
        'plus2sd',
        'plus3sd',
        'indeks',
    ];

    protected $casts = [
        'median' => 'decimal:4',
        'minus1sd' => 'decimal:4',
        'minus2sd' => 'decimal:4',
        'minus3sd' => 'decimal:4',
        'plus1sd' => 'decimal:4',
        'plus2sd' => 'decimal:4',
        'plus3sd' => 'decimal:4',
    ];

    /**
     * Tentukan status gizi berdasarkan IMT dan standar WHO
     */
    public static function tentukanStatusGizi(float $imt, int $usiaBulan, string $jenisKelamin): array
    {
        $standar = self::where('jenis_kelamin', $jenisKelamin)
            ->where('usia_bulan', $usiaBulan)
            ->where('indeks', 'IMT/U')
            ->first();

        if (!$standar) {
            return ['status' => 'Data standar tidak tersedia', 'z_score' => null];
        }

        // Hitung Z-Score sederhana
        if ($imt < $standar->minus3sd) {
            return ['status' => 'Gizi Buruk', 'z_score' => -3];
        } elseif ($imt < $standar->minus2sd) {
            return ['status' => 'Gizi Kurang', 'z_score' => -2];
        } elseif ($imt < $standar->minus1sd) {
            return ['status' => 'Gizi Kurang Ringan', 'z_score' => -1];
        } elseif ($imt <= $standar->plus1sd) {
            return ['status' => 'Gizi Baik', 'z_score' => 0];
        } elseif ($imt <= $standar->plus2sd) {
            return ['status' => 'Gizi Lebih', 'z_score' => 1];
        } elseif ($imt <= $standar->plus3sd) {
            return ['status' => 'Obesitas', 'z_score' => 2];
        } else {
            return ['status' => 'Obesitas Berat', 'z_score' => 3];
        }
    }
}
