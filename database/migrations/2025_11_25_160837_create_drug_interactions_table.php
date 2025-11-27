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
        Schema::create('drug_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('drug1_id')->constrained('drugs')->onDelete('cascade');
            $table->foreignId('drug2_id')->constrained('drugs')->onDelete('cascade');
            $table->enum('severity', ['mild', 'moderate', 'severe', 'contraindicated'])->default('moderate');
            $table->text('description')->nullable(); // Deskripsi interaksi
            $table->text('mechanism')->nullable(); // Mekanisme interaksi
            $table->text('management')->nullable(); // Penatalaksanaan
            $table->text('references')->nullable(); // Referensi
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Ensure unique combination
            $table->unique(['drug1_id', 'drug2_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drug_interactions');
    }
};
