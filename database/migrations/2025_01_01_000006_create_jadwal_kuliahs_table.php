<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('jadwal_kuliahs', function (Blueprint $table) {
            $table->id();
            $table->string('mata_kuliah');
            $table->string('dosen');
            $table->string('hari');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('ruangan')->nullable();
            $table->string('semester');
            $table->string('tahun_akademik');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('jadwal_kuliahs'); }
};
