<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresensiMakan extends Model
{
    protected $table = 'presensi_makan';

    protected $fillable = [
        'siswa_id',
        'jadwal_id',
        'tanggal',
        'status_makan',
        'keterangan',
        'recorded_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function jadwalMakan(): BelongsTo
    {
        return $this->belongsTo(JadwalMakan::class, 'jadwal_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
