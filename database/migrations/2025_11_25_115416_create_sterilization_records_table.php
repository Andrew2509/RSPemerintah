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
        Schema::create('sterilization_records', function (Blueprint $table) {
            $table->id();
            $table->string('batch_number')->unique()->comment('Kode batch sterilisasi');
            $table->string('sterilization_method')->comment('Metode sterilisasi (autoclave, eto, etc)');
            $table->datetime('sterilization_date');
            $table->datetime('expiry_date')->comment('Tanggal kadaluarsa sterilisasi');
            $table->json('equipment_items')->comment('Daftar alat yang disterilkan');
            $table->foreignId('sterilized_by')->nullable()->constrained('staff')->onDelete('set null');
            $table->enum('status', ['sterilized', 'in_use', 'expired', 'returned_to_cssd'])->default('sterilized');
            $table->datetime('returned_to_cssd_at')->nullable()->comment('Jadwal pengembalian ke CSSD');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('batch_number');
            $table->index('status');
            $table->index('expiry_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sterilization_records');
    }
};
