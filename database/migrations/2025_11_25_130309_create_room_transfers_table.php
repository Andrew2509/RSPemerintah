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
        Schema::create('room_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('from_room_id')->nullable()->constrained('rooms')->onDelete('set null');
            $table->foreignId('from_bed_id')->nullable()->constrained('beds')->onDelete('set null');
            $table->foreignId('to_room_id')->constrained('rooms')->onDelete('restrict');
            $table->foreignId('to_bed_id')->constrained('beds')->onDelete('restrict');
            $table->datetime('transfer_date');
            $table->text('transfer_reason')->nullable()->comment('Alasan perpindahan');
            $table->enum('risk_level', ['low', 'medium', 'high', 'critical'])->default('low')->comment('Tingkat risiko infeksi silang');
            $table->text('risk_notes')->nullable()->comment('Catatan risiko infeksi silang');
            $table->boolean('requires_isolation')->default(false)->comment('Memerlukan isolasi');
            $table->enum('isolation_type', ['airborne', 'droplet', 'contact', 'none'])->nullable()->comment('Jenis isolasi yang diperlukan');
            $table->foreignId('transferred_by')->nullable()->constrained('staff')->onDelete('set null')->comment('Staff yang melakukan transfer');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['patient_id', 'transfer_date']);
            $table->index('transfer_date');
            $table->index('risk_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_transfers');
    }
};
