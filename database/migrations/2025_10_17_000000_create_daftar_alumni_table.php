<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('daftar_alumni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nis')->unique();
            $table->string('nama_siswa');
            $table->string('nama_orang_tua');
            $table->string('tempat_tanggal_lahir');
            $table->string('sttp_nomor_tahun');
            $table->string('sekolah_asal');
            $table->string('pekerjaan_kuliah');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daftar_alumni');
    }
};
