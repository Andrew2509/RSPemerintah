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
        Schema::create('lab_samples', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_order_id')->constrained('lab_orders')->onDelete('cascade');
            $table->foreignId('lab_test_id')->constrained('lab_tests')->onDelete('restrict');
            $table->string('sample_barcode')->unique()->comment('Barcode tube sampel');
            $table->string('tube_type')->nullable()->comment('Jenis tabung');
            $table->enum('status', [
                'pending',
                'collected',
                'in_transit',
                'received',
                'processing',
                'completed',
                'rejected'
            ])->default('pending');
            $table->datetime('collected_at')->nullable()->comment('Waktu pengambilan');
            $table->datetime('sent_at')->nullable()->comment('Waktu dikirim ke lab');
            $table->datetime('received_at')->nullable()->comment('Waktu diterima lab');
            $table->datetime('processed_at')->nullable()->comment('Waktu diproses');
            $table->text('collection_notes')->nullable()->comment('Catatan pengambilan');
            $table->text('rejection_reason')->nullable()->comment('Alasan penolakan');
            $table->foreignId('collected_by')->nullable()->constrained('staff')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('sample_barcode');
            $table->index('status');
            $table->index(['lab_order_id', 'lab_test_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_samples');
    }
};
