<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standar_gizi', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->integer('usia_bulan')->comment('Usia dalam bulan');
            $table->decimal('median', 8, 4)->comment('Nilai median WHO');
            $table->decimal('minus1sd', 8, 4)->comment('-1 SD');
            $table->decimal('minus2sd', 8, 4)->comment('-2 SD');
            $table->decimal('minus3sd', 8, 4)->comment('-3 SD');
            $table->decimal('plus1sd', 8, 4)->comment('+1 SD');
            $table->decimal('plus2sd', 8, 4)->comment('+2 SD');
            $table->decimal('plus3sd', 8, 4)->comment('+3 SD');
            $table->enum('indeks', ['BB/U', 'TB/U', 'IMT/U'])->comment('Jenis indeks antropometri');
            $table->timestamps();

            $table->index(['jenis_kelamin', 'usia_bulan', 'indeks']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standar_gizi');
    }
};
