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
        Schema::create('lab_tests', function (Blueprint $table) {
            $table->id();
            $table->string('test_code')->unique()->comment('Kode pemeriksaan');
            $table->string('test_name')->comment('Nama pemeriksaan');
            $table->text('description')->nullable()->comment('Deskripsi pemeriksaan');
            $table->string('category')->nullable()->comment('Kategori (Hematologi, Kimia Klinik, dll)');
            $table->string('specimen_type')->nullable()->comment('Jenis spesimen (Darah, Urine, dll)');
            $table->text('normal_range')->nullable()->comment('Nilai normal');
            $table->string('unit')->nullable()->comment('Satuan');
            $table->decimal('price', 15, 2)->default(0)->comment('Harga');
            $table->integer('processing_time_hours')->default(24)->comment('Waktu proses (jam)');
            $table->boolean('requires_fasting')->default(false)->comment('Perlu puasa');
            $table->text('preparation_instructions')->nullable()->comment('Instruksi persiapan');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('test_code');
            $table->index('category');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_tests');
    }
};
