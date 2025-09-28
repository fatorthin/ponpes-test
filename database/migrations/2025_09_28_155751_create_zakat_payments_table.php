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
        Schema::create('zakat_payments', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pembayaran')->unique();
            $table->foreignId('muzakki_id')->constrained()->onDelete('cascade');
            $table->foreignId('zakat_type_id')->constrained()->onDelete('cascade');
            $table->foreignId('amil_id')->constrained('users')->onDelete('cascade');
            
            // Data Pembayaran
            $table->decimal('jumlah_zakat', 15, 2);
            $table->enum('satuan', ['kg', 'gram', 'rupiah', 'ekor'])->default('rupiah');
            $table->decimal('nilai_satuan', 15, 2)->nullable(); // Harga per satuan
            $table->decimal('total_nilai', 15, 2); // Total nilai dalam rupiah
            
            // Data Harta (untuk zakat mal)
            $table->decimal('nilai_harta', 15, 2)->nullable();
            $table->decimal('nisab_harta', 15, 2)->nullable();
            $table->text('detail_harta')->nullable(); // JSON detail harta
            
            // Data Pembayaran
            $table->enum('metode_pembayaran', ['tunai', 'transfer', 'ewallet', 'qris'])->default('tunai');
            $table->string('no_rekening')->nullable();
            $table->string('nama_bank')->nullable();
            $table->string('bukti_pembayaran')->nullable(); // Path file bukti
            
            // Status Pembayaran
            $table->enum('status', ['pending', 'lunas', 'gagal', 'dibatalkan'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamp('tanggal_pembayaran')->nullable();
            $table->timestamp('tanggal_konfirmasi')->nullable();
            
            // Data Tambahan
            $table->string('tahun_hijriah')->nullable();
            $table->string('bulan_hijriah')->nullable();
            $table->text('doa_muzakki')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zakat_payments');
    }
};
