<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 public function up()
{
    Schema::table('dosens', function (Blueprint $table) {
        $table->dropColumn(['jabatan', 'bidang_keahlian']);
        $table->string('nip')->nullable()->after('nama');
    });
}

public function down()
{
    Schema::table('dosens', function (Blueprint $table) {
        $table->dropColumn('nip');
        $table->string('jabatan')->nullable()->after('nama');
        $table->string('bidang_keahlian')->nullable()->after('jabatan');
    });
}
};