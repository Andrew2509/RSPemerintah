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
        Schema::create('medical_equipment', function (Blueprint $table) {
            $table->id();
            $table->string('equipment_code')->unique()->comment('Kode alat');
            $table->string('barcode')->unique()->comment('Barcode untuk tracking');
            $table->string('name');
            $table->enum('equipment_type', ['ventilator', 'infusion_pump', 'monitor', 'defibrillator', 'other']);
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();
            $table->boolean('is_iot_enabled')->default(false)->comment('Apakah terhubung IoT');
            $table->string('iot_device_id')->nullable()->comment('ID device IoT');
            $table->enum('status', ['available', 'in_use', 'maintenance', 'damaged'])->default('available');
            $table->foreignId('current_patient_id')->nullable()->constrained('patients')->onDelete('set null');
            $table->datetime('attached_at')->nullable()->comment('Waktu dipasang ke pasien');
            $table->datetime('detached_at')->nullable()->comment('Waktu dilepas dari pasien');
            $table->json('iot_data')->nullable()->comment('Data real-time dari IoT');
            $table->datetime('last_iot_update')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('barcode');
            $table->index('equipment_type');
            $table->index('status');
            $table->index('current_patient_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_equipment');
    }
};
