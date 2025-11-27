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
        Schema::create('compoundings', function (Blueprint $table) {
            $table->id();
            $table->string('compounding_number')->unique(); // Nomor racikan
            $table->foreignId('prescription_item_id')->constrained('prescription_items')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->string('form')->nullable(); // Bentuk: salep, kapsul, dll
            $table->string('quantity')->nullable(); // Jumlah racikan
            $table->text('instructions')->nullable(); // Petunjuk penggunaan
            $table->enum('status', ['pending', 'preparing', 'ready', 'dispensed', 'cancelled'])->default('pending');
            $table->foreignId('prepared_by')->nullable()->constrained('staff')->onDelete('set null'); // Disiapkan oleh
            $table->timestamp('prepared_at')->nullable();
            $table->timestamp('ready_at')->nullable();
            $table->timestamp('dispensed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::table('prescription_items', function (Blueprint $table) {
            $table->foreign('compounding_id')
                ->references('id')
                ->on('compoundings')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescription_items', function (Blueprint $table) {
            $table->dropForeign(['compounding_id']);
        });

        Schema::dropIfExists('compoundings');
    }
};
