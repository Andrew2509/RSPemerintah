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
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->string('prescription_number')->unique(); // Nomor resep
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained('staff')->onDelete('restrict'); // Dokter yang meresepkan
            $table->foreignId('pharmacist_id')->nullable()->constrained('staff')->onDelete('set null'); // Apoteker yang validasi
            $table->date('prescription_date');
            $table->enum('status', ['draft', 'pending', 'validated', 'dispensed', 'completed', 'cancelled', 'rejected'])->default('draft');
            $table->text('diagnosis')->nullable(); // Diagnosis
            $table->text('notes')->nullable(); // Catatan dokter
            $table->text('pharmacy_notes')->nullable(); // Catatan farmasi
            $table->text('rejection_reason')->nullable(); // Alasan penolakan
            $table->boolean('allergy_checked')->default(false); // Sudah dicek alergi
            $table->boolean('interaction_checked')->default(false); // Sudah dicek interaksi
            $table->boolean('has_interactions')->default(false); // Ada interaksi
            $table->boolean('has_allergy_risk')->default(false); // Ada risiko alergi
            $table->timestamp('validated_at')->nullable();
            $table->timestamp('dispensed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
