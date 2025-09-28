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
        Schema::create('ustadzs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nip')->unique(); // Nomor Induk Pengajar
            $table->string('nama_lengkap');
            $table->string('nama_panggilan')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir');
            $table->string('tempat_lahir');
            $table->text('alamat_lengkap');
            $table->string('no_telepon');
            $table->string('foto')->nullable();
            
            // Data Pendidikan
            $table->string('pendidikan_terakhir');
            $table->string('institusi_pendidikan');
            $table->string('jurusan')->nullable();
            $table->year('tahun_lulus');
            
            // Data Kepegawaian
            $table->enum('status', ['aktif', 'tidak_aktif', 'pensiun'])->default('aktif');
            $table->date('tanggal_masuk');
            $table->date('tanggal_keluar')->nullable();
            $table->enum('jenis_pegawai', ['tetap', 'honorer', 'guru_bantu'])->default('honorer');
            
            // Data Keahlian
            $table->text('keahlian_khusus')->nullable();
            $table->text('sertifikasi')->nullable();
            $table->text('pengalaman_mengajar')->nullable();
            
            // Data Keuangan
            $table->decimal('gaji_pokok', 15, 2)->default(0);
            $table->decimal('tunjangan', 15, 2)->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ustadzs');
    }
};
