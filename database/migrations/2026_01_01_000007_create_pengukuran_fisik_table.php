<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengukuran_fisik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->date('tgl_ukur');
            $table->decimal('tinggi_badan', 5, 2)->comment('Tinggi badan dalam cm');
            $table->decimal('berat_badan', 5, 2)->comment('Berat badan dalam kg');
            $table->decimal('imt', 5, 2)->nullable()->comment('Indeks Massa Tubuh');
            $table->string('status_gizi', 50)->nullable()->comment('Sangat Kurus/Kurus/Normal/Gemuk/Obesitas');
            $table->decimal('z_score', 5, 2)->nullable()->comment('Z-Score berdasarkan WHO');
            $table->foreignId('recorded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index(['siswa_id', 'tgl_ukur']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengukuran_fisik');
    }
};
