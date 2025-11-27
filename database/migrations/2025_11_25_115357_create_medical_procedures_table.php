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
        if (Schema::hasTable('medical_procedures')) {
            return;
        }
        
        Schema::create('medical_procedures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained('staff')->onDelete('restrict');
            $table->string('procedure_code')->unique()->comment('Kode tindakan');
            $table->string('procedure_name');
            $table->text('procedure_description')->nullable();
            $table->enum('procedure_type', ['diagnostic', 'therapeutic', 'surgical', 'emergency', 'other']);
            $table->datetime('procedure_date');
            $table->text('procedure_notes')->nullable();
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'cancelled']);
            
            // E-Signature
            $table->text('doctor_signature')->nullable()->comment('E-signature dokter');
            $table->datetime('signed_at')->nullable();
            $table->string('signature_hash')->nullable()->comment('Hash untuk verifikasi');
            
            // Material tracking
            $table->json('materials_used')->nullable()->comment('Material yang digunakan dengan barcode');
            
            // Equipment tracking
            $table->json('equipment_used')->nullable()->comment('Alat medis yang digunakan');
            
            // Sterilization requirement
            $table->boolean('requires_sterilization')->default(false);
            $table->unsignedBigInteger('sterilization_record_id')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['patient_id', 'procedure_date']);
            $table->index('doctor_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_procedures');
    }
};
