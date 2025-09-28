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
        Schema::create('muzakkis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_muzakki')->unique();
            $table->string('nama_lengkap');
            $table->string('nama_panggilan')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->text('alamat_lengkap');
            $table->string('no_telepon');
            $table->string('email')->nullable();
            $table->string('foto')->nullable();
            
            // Data Pekerjaan
            $table->string('pekerjaan')->nullable();
            $table->string('nama_perusahaan')->nullable();
            $table->text('alamat_perusahaan')->nullable();
            $table->string('no_telepon_perusahaan')->nullable();
            
            // Kategori Muzakki
            $table->enum('kategori', ['individu', 'perusahaan', 'instansi', 'yayasan'])->default('individu');
            $table->enum('status', ['aktif', 'tidak_aktif', 'blacklist'])->default('aktif');
            
            // Data Keuangan
            $table->decimal('penghasilan_bulanan', 15, 2)->nullable();
            $table->text('sumber_penghasilan')->nullable();
            
            // Data Tambahan
            $table->text('catatan')->nullable();
            $table->date('tanggal_daftar');
            $table->date('tanggal_terakhir_bayar')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('muzakkis');
    }
};
