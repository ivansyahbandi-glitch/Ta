<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_kesehatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->text('alergi_makanan')->nullable()->comment('Daftar alergi makanan');
            $table->text('riwayat_penyakit')->nullable()->comment('Riwayat penyakit');
            $table->text('catatan_khusus')->nullable()->comment('Catatan kesehatan lainnya');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_kesehatan');
    }
};
