<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presensi_makan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->foreignId('jadwal_id')->nullable()->constrained('jadwal_makan')->onDelete('set null');
            $table->date('tanggal');
            $table->enum('status_makan', ['Habis', 'Sisa Sedikit', 'Sisa Banyak', 'Tidak Makan'])->default('Habis');
            $table->text('keterangan')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index(['siswa_id', 'tanggal']);
            $table->unique(['siswa_id', 'tanggal', 'jadwal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensi_makan');
    }
};
