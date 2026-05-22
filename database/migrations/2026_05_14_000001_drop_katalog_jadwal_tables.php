<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus tabel katalog_menu dan jadwal_makan yang sudah tidak digunakan.
     */
    public function up(): void
    {
        Schema::dropIfExists('jadwal_makan');
        Schema::dropIfExists('katalog_menu');
    }

    public function down(): void
    {
        Schema::create('katalog_menu', function ($table) {
            $table->id();
            $table->string('nama_menu');
            $table->text('deskripsi')->nullable();
            $table->string('kategori')->nullable();
            $table->string('alergen')->nullable();
            $table->timestamps();
        });

        Schema::create('jadwal_makan', function ($table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('katalog_menu')->onDelete('cascade');
            $table->date('tanggal');
            $table->string('waktu_makan')->default('Makan Siang');
            $table->timestamps();
        });
    }
};
