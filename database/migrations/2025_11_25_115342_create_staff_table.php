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
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('employee_number')->unique()->comment('NIP/NIDN');
            $table->string('name');
            $table->enum('type', ['doctor', 'nurse'])->comment('Jenis staff');
            $table->enum('level', ['senior', 'middle', 'junior'])->nullable()->comment('Level staff');
            $table->string('specialization')->nullable()->comment('Spesialisasi (untuk dokter)');
            $table->string('sub_specialization')->nullable()->comment('Sub-spesialisasi');
            $table->string('license_number')->nullable()->comment('SIP/STR');
            $table->date('license_issued_at')->nullable();
            $table->date('license_expires_at')->nullable();
            $table->string('license_file')->nullable()->comment('File SIP/STR');
            $table->json('departments')->nullable()->comment('Departemen yang bisa ditugaskan (ICU, isolasi, bedah, IGD)');
            $table->boolean('is_on_call')->default(false)->comment('Konsultan on-call');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
