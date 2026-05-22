<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('presensi_makan', function (Blueprint $table) {
            $table->string('nama_menu', 100)->nullable()->after('jadwal_id');
            $table->string('alergen', 255)->nullable()->after('nama_menu');
            $table->foreignId('jadwal_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('presensi_makan', function (Blueprint $table) {
            //
        });
    }
};
