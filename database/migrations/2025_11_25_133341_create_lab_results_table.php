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
        Schema::create('lab_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_order_id')->constrained('lab_orders')->onDelete('cascade');
            $table->foreignId('lab_sample_id')->nullable()->constrained('lab_samples')->onDelete('set null');
            $table->foreignId('lab_test_id')->constrained('lab_tests')->onDelete('restrict');
            $table->string('result_value')->nullable()->comment('Nilai hasil');
            $table->string('result_unit')->nullable()->comment('Satuan hasil');
            $table->text('result_text')->nullable()->comment('Hasil dalam bentuk teks');
            $table->enum('result_status', ['normal', 'abnormal', 'critical'])->nullable()->comment('Status hasil');
            $table->text('reference_range')->nullable()->comment('Nilai referensi');
            $table->text('interpretation')->nullable()->comment('Interpretasi hasil');
            $table->datetime('result_date')->comment('Tanggal hasil');
            $table->datetime('verified_at')->nullable()->comment('Waktu verifikasi');
            $table->foreignId('verified_by')->nullable()->constrained('staff')->onDelete('set null');
            $table->boolean('is_verified')->default(false);
            $table->text('notes')->nullable();
            $table->json('raw_data')->nullable()->comment('Data mentah dari API eksternal');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['lab_order_id', 'lab_test_id']);
            $table->index('result_date');
            $table->index('is_verified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_results');
    }
};
