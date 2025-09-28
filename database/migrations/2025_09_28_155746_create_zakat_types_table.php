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
        Schema::create('zakat_types', function (Blueprint $table) {
            $table->id();
            $table->string('kode_jenis')->unique();
            $table->string('nama_jenis');
            $table->text('deskripsi')->nullable();
            $table->enum('kategori', [
                'zakat_fitrah',      // Zakat fitrah (beras/uang)
                'zakat_mal',         // Zakat harta (emas, perak, tabungan)
                'zakat_profesi',     // Zakat penghasilan
                'zakat_perdagangan', // Zakat perdagangan
                'zakat_pertanian',   // Zakat pertanian
                'zakat_ternak',      // Zakat ternak
                'zakat_emas_perak',  // Zakat emas dan perak
                'zakat_investasi'    // Zakat investasi
            ]);
            
            // Data Nisab dan Perhitungan
            $table->decimal('nisab_emas', 10, 2)->nullable(); // 85 gram
            $table->decimal('nisab_perak', 10, 2)->nullable(); // 595 gram
            $table->decimal('nisab_uang', 15, 2)->nullable(); // Setara harga emas
            $table->decimal('persentase_zakat', 5, 2)->default(2.5); // 2.5%
            
            // Data Tambahan
            $table->text('cara_perhitungan')->nullable();
            $table->text('syarat_wajib')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('urutan')->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zakat_types');
    }
};
