<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('prestasi_mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_mahasiswa');
            $table->string('judul_prestasi');
            $table->string('tingkat'); // nasional, internasional, regional
            $table->string('penghargaan'); // juara 1, 2, 3, medali, dll
            $table->year('tahun');
            $table->string('penyelenggara')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('prestasi_mahasiswas'); }
};
