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
        Schema::create('mustahiks', function (Blueprint $table) {
            $table->id();
            $table->string('kode_mustahik')->unique();
            $table->string('nama_lengkap');
            $table->string('nama_panggilan')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->text('alamat_lengkap');
            $table->string('no_telepon');
            $table->string('email')->nullable();
            $table->string('foto')->nullable();
            
            // Data Keluarga
            $table->enum('status_keluarga', ['kepala_keluarga', 'istri', 'anak', 'orang_tua', 'lainnya'])->default('kepala_keluarga');
            $table->integer('jumlah_anggota_keluarga')->default(1);
            $table->text('data_keluarga')->nullable(); // JSON data anggota keluarga
            
            // Data Ekonomi
            $table->decimal('penghasilan_bulanan', 15, 2)->nullable();
            $table->text('sumber_penghasilan')->nullable();
            $table->text('pengeluaran_bulanan')->nullable();
            $table->text('aset_yang_dimiliki')->nullable();
            
            // Kategori 8 Asnaf
            $table->enum('kategori_asnaf', [
                'fakir',           // Orang yang tidak memiliki harta
                'miskin',          // Orang yang memiliki harta tapi tidak cukup
                'amil',            // Pengurus zakat
                'muallaf',         // Orang yang baru masuk Islam
                'riqab',           // Budak yang ingin memerdekakan diri
                'gharim',          // Orang yang berhutang untuk kemaslahatan
                'fisabilillah',    // Orang yang berjuang di jalan Allah
                'ibnu_sabil'       // Musafir yang kehabisan bekal
            ]);
            
            // Data Verifikasi
            $table->enum('status_verifikasi', ['pending', 'terverifikasi', 'ditolak'])->default('pending');
            $table->text('alasan_verifikasi')->nullable();
            $table->foreignId('verifikator_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('tanggal_verifikasi')->nullable();
            
            // Data Tambahan
            $table->text('catatan')->nullable();
            $table->text('dokumen_pendukung')->nullable(); // JSON path dokumen
            $table->date('tanggal_daftar');
            $table->date('tanggal_terakhir_terima')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mustahiks');
    }
};
