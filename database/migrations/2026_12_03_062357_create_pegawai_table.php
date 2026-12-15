<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pegawai');
            $table->string('nomor_kontak', 30);
            $table->string('jabatan');
            $table->string('status')->default('Aktif');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};