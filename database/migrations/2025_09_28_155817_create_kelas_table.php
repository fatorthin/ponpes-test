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
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kelas')->unique();
            $table->string('nama_kelas'); // 1A, 2B, dll
            $table->string('tingkat'); // 1, 2, 3, dll
            $table->foreignId('academic_year_id')->constrained()->onDelete('cascade');
            $table->foreignId('wali_kelas_id')->nullable()->constrained('ustadzs')->onDelete('set null');
            $table->integer('kapasitas')->default(30);
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
