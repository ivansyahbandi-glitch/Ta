<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KatalogMenu extends Model
{
    protected $table = 'katalog_menu';

    protected $fillable = [
        'nama_menu',
        'deskripsi',
        'komposisi',
        'kalori',
        'alergen',
    ];

    protected $casts = [
        'kalori' => 'decimal:2',
    ];

    public function jadwalMakan(): HasMany
    {
        return $this->hasMany(JadwalMakan::class, 'menu_id');
    }
}
