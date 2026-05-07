<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('katalog_menu', function (Blueprint $table) {
            $table->id();
            $table->string('nama_menu', 100);
            $table->text('deskripsi')->nullable();
            $table->text('komposisi')->nullable()->comment('Bahan-bahan makanan');
            $table->decimal('kalori', 8, 2)->nullable()->comment('Jumlah kalori (kkal)');
            $table->text('alergen')->nullable()->comment('Kandungan alergen');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('katalog_menu');
    }
};
