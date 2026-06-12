<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('akreditasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lembaga');
            $table->string('nilai');
            $table->string('tahun');
            $table->date('berlaku_sampai')->nullable();
            $table->string('sertifikat')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('akreditasis'); }
};
