<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('matkuls', function (Blueprint $table) {
            $table->renameColumn('kode', 'kode_mk');
            $table->renameColumn('nama', 'nama_mk');
            $table->integer('sks')->after('nama_mk')->default(0);
            $table->integer('semester')->after('sks')->default(1);
            $table->string('ruangan')->after('jurusan')->nullable();
            $table->string('dosen')->after('ruangan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('matkuls', function (Blueprint $table) {
            $table->renameColumn('kode_mk', 'kode');
            $table->renameColumn('nama_mk', 'nama');
            $table->dropColumn(['sks', 'semester', 'ruangan', 'dosen']);
        });
    }
};
