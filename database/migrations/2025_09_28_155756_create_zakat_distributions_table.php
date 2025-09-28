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
        Schema::create('zakat_distributions', function (Blueprint $table) {
            $table->id();
            $table->string('kode_distribusi')->unique();
            $table->foreignId('mustahik_id')->constrained()->onDelete('cascade');
            $table->foreignId('amil_id')->constrained('users')->onDelete('cascade');
            
            // Data Distribusi
            $table->decimal('jumlah_distribusi', 15, 2);
            $table->enum('jenis_bantuan', [
                'bantuan_langsung_tunai',  // BLT
                'bantuan_pendidikan',      // Beasiswa, buku, seragam
                'bantuan_kesehatan',       // Obat, perawatan
                'modal_usaha',            // Modal untuk berdagang
                'bantuan_rumah',          // Renovasi, pembangunan
                'bantuan_makanan',        // Sembako, makanan
                'bantuan_pakaian',        // Pakaian, sandang
                'bantuan_lainnya'         // Bantuan lainnya
            ]);
            
            // Data Program
            $table->string('nama_program')->nullable();
            $table->text('deskripsi_program')->nullable();
            $table->date('tanggal_distribusi');
            $table->string('lokasi_distribusi')->nullable();
            
            // Data Penerima
            $table->text('data_penerima')->nullable(); // JSON data penerima
            $table->integer('jumlah_penerima')->default(1);
            $table->text('keterangan_penerima')->nullable();
            
            // Data Tambahan
            $table->text('catatan')->nullable();
            $table->text('dokumen_pendukung')->nullable(); // JSON path dokumen
            $table->text('foto_distribusi')->nullable(); // JSON path foto
            $table->enum('status', ['direncanakan', 'berlangsung', 'selesai', 'dibatalkan'])->default('direncanakan');
            
            // Data Verifikasi
            $table->foreignId('verifikator_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('tanggal_verifikasi')->nullable();
            $table->text('catatan_verifikasi')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zakat_distributions');
    }
};
