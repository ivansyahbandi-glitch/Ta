<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalMakan extends Model
{
    protected $table = 'jadwal_makan';

    protected $fillable = [
        'menu_id',
        'tanggal',
        'waktu_makan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(KatalogMenu::class, 'menu_id');
    }

    public function presensiMakan(): HasMany
    {
        return $this->hasMany(PresensiMakan::class, 'jadwal_id');
    }
}
