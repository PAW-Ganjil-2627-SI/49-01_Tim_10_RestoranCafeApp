<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pegawai')) {
            return;
        }

        Schema::create('pegawai', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_pegawai', 100);
            $table->string('nomor_kontak', 30);
            $table->string('jabatan', 50);
            $table->string('status', 30)->default('Aktif');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
