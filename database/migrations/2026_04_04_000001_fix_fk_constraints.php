<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fix Critical #3: Tambah FK constraint pada referensi_id → siswa
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('referensi_id')
                ->references('id')
                ->on('siswa')
                ->onDelete('set null');
        });

        // Fix Warning #9: Ubah onDelete cascade → restrict pada kelas_id → kelas di tabel siswa
        Schema::table('siswa', function (Blueprint $table) {
            $table->dropForeign(['kelas_id']);
            $table->foreign('kelas_id')
                ->references('id')
                ->on('kelas')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['referensi_id']);
        });

        Schema::table('siswa', function (Blueprint $table) {
            $table->dropForeign(['kelas_id']);
            $table->foreign('kelas_id')
                ->references('id')
                ->on('kelas')
                ->onDelete('cascade');
        });
    }
};
