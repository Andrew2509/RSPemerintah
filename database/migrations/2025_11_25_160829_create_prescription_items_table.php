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
        Schema::create('prescription_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained('prescriptions')->onDelete('cascade');
            $table->foreignId('drug_id')->constrained('drugs')->onDelete('restrict');
            $table->integer('quantity'); // Jumlah
            $table->string('unit')->default('tablet'); // Satuan
            $table->string('dosage')->nullable(); // Dosis: 1x2, 2x1, dll
            $table->text('instructions')->nullable(); // Petunjuk penggunaan
            $table->integer('dispensed_quantity')->default(0); // Jumlah yang sudah diserahkan
            $table->boolean('is_compounding')->default(false); // Apakah item ini racikan
            $table->foreignId('compounding_id')->nullable();
            $table->enum('stock_status', ['available', 'out_of_stock', 'partial'])->default('available');
            $table->boolean('external_purchase')->default(false); // Beli luar RS
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescription_items');
    }
};
