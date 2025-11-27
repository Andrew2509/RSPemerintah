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
        Schema::create('lab_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique()->comment('Nomor order');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('doctor_id')->nullable()->constrained('staff')->onDelete('set null')->comment('Dokter yang meminta');
            $table->foreignId('lab_id')->constrained('labs')->onDelete('restrict');
            $table->enum('order_type', ['routine', 'urgent', 'stat'])->default('routine')->comment('Jenis order');
            $table->enum('status', [
                'pending',
                'collected',
                'in_transit',
                'received',
                'processing',
                'completed',
                'verified',
                'rejected',
                'cancelled'
            ])->default('pending');
            $table->datetime('ordered_at')->comment('Waktu order');
            $table->datetime('collected_at')->nullable()->comment('Waktu pengambilan sampel');
            $table->datetime('expected_result_at')->nullable()->comment('Waktu hasil diharapkan');
            $table->datetime('completed_at')->nullable()->comment('Waktu selesai');
            $table->text('clinical_notes')->nullable()->comment('Catatan klinis');
            $table->text('rejection_reason')->nullable()->comment('Alasan penolakan');
            $table->foreignId('ordered_by')->nullable()->constrained('staff')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['patient_id', 'ordered_at']);
            $table->index('status');
            $table->index('lab_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_orders');
    }
};
