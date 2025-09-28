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
        Schema::create('santris', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nis')->unique(); // Nomor Induk Santri
            $table->string('nama_lengkap');
            $table->string('nama_panggilan')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir');
            $table->string('tempat_lahir');
            $table->text('alamat_lengkap');
            $table->string('no_telepon')->nullable();
            $table->string('foto')->nullable();

            // Data Orang Tua/Wali
            $table->string('nama_ayah');
            $table->string('nama_ibu');
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            $table->string('no_telepon_ortu')->nullable();
            $table->text('alamat_ortu')->nullable();

            // Data Asal
            $table->string('asal_sekolah')->nullable();
            $table->string('kelas_terakhir')->nullable();

            // Data Pondok
            $table->unsignedBigInteger('kelas_id')->nullable();
            $table->string('kamar_asrama')->nullable();
            $table->enum('status', ['aktif', 'alumni', 'drop_out', 'pindah'])->default('aktif');
            $table->date('tanggal_masuk');
            $table->date('tanggal_keluar')->nullable();

            // Data Kesehatan
            $table->string('golongan_darah')->nullable();
            $table->text('riwayat_penyakit')->nullable();
            $table->text('alergi')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('santris');
    }
};
