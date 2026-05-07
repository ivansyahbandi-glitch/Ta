<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatKesehatan extends Model
{
    protected $table = 'riwayat_kesehatan';

    protected $fillable = [
        'siswa_id',
        'alergi_makanan',
        'riwayat_penyakit',
        'catatan_khusus',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }
}
