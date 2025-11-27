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
        Schema::create('compounding_ingredients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compounding_id')->constrained('compoundings')->onDelete('cascade');
            $table->foreignId('drug_id')->constrained('drugs')->onDelete('restrict');
            $table->string('batch_number')->nullable(); // Nomor batch bahan
            $table->decimal('quantity', 10, 3); // Jumlah bahan
            $table->string('unit'); // Satuan: mg, ml, g, dll
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compounding_ingredients');
    }
};
