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
        Schema::create('medical_materials', function (Blueprint $table) {
            $table->id();
            $table->string('material_code')->unique()->comment('Kode material');
            $table->string('barcode')->unique()->comment('Barcode untuk tracking');
            $table->string('name');
            $table->string('category')->comment('Kategori material');
            $table->string('unit')->comment('Satuan (pcs, box, vial, etc)');
            $table->integer('stock_quantity')->default(0);
            $table->integer('min_stock')->default(0)->comment('Minimum stock');
            $table->decimal('unit_price', 15, 2)->nullable();
            $table->string('supplier')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('batch_number')->nullable();
            $table->enum('status', ['available', 'used', 'expired', 'damaged'])->default('available');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('barcode');
            $table->index('category');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_materials');
    }
};
