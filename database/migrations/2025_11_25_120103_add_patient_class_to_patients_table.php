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
        Schema::table('patients', function (Blueprint $table) {
            $table->enum('patient_class', ['vvip', 'vip', 'class_1', 'class_2', 'class_3'])->nullable()->after('service_type')->comment('Kelas pasien untuk penugasan SDM');
            $table->foreignId('assigned_doctor_id')->nullable()->after('patient_class')->constrained('staff')->onDelete('set null')->comment('Dokter yang ditugaskan');
            $table->foreignId('assigned_nurse_id')->nullable()->after('assigned_doctor_id')->constrained('staff')->onDelete('set null')->comment('Perawat yang ditugaskan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropForeign(['assigned_nurse_id']);
            $table->dropForeign(['assigned_doctor_id']);
            $table->dropColumn(['patient_class', 'assigned_doctor_id', 'assigned_nurse_id']);
        });
    }
};
