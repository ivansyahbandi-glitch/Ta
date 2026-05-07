<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_makan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('katalog_menu')->onDelete('cascade');
            $table->date('tanggal');
            $table->enum('waktu_makan', ['pagi', 'siang'])->default('siang');
            $table->timestamps();

            $table->index(['tanggal', 'waktu_makan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_makan');
    }
};
