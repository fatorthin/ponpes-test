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
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->enum('jenis_transaksi', ['masuk', 'keluar']);
            $table->enum('kategori', [
                'spp',              // SPP santri
                'uang_pangkal',     // Uang pangkal
                'uang_makan',       // Uang makan
                'uang_asrama',      // Uang asrama
                'gaji_ustadz',      // Gaji pengajar
                'operasional',      // Biaya operasional
                'maintenance',      // Perawatan fasilitas
                'listrik',          // Tagihan listrik
                'air',              // Tagihan air
                'telepon',          // Tagihan telepon
                'internet',         // Tagihan internet
                'lainnya'           // Transaksi lainnya
            ]);
            
            // Data Transaksi
            $table->decimal('jumlah', 15, 2);
            $table->text('deskripsi');
            $table->date('tanggal_transaksi');
            $table->string('metode_pembayaran')->nullable();
            
            // Data Referensi
            $table->foreignId('santri_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('ustadz_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('input_by')->constrained('users')->onDelete('cascade');
            
            // Data Tambahan
            $table->text('catatan')->nullable();
            $table->string('bukti_transaksi')->nullable(); // Path file bukti
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('confirmed');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_transactions');
    }
};
