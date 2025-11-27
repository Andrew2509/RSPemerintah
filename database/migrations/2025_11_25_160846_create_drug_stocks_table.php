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
        Schema::create('drug_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('drug_id')->constrained('drugs')->onDelete('cascade');
            $table->string('batch_number')->nullable(); // Nomor batch
            $table->date('expiry_date')->nullable(); // Tanggal kadaluarsa
            $table->integer('quantity')->default(0); // Stok tersedia
            $table->integer('reserved_quantity')->default(0); // Stok yang sudah dipesan
            $table->integer('minimum_stock')->default(10); // Stok minimum
            $table->integer('maximum_stock')->default(1000); // Stok maksimum
            $table->decimal('purchase_price', 12, 2)->nullable(); // Harga beli
            $table->date('purchase_date')->nullable(); // Tanggal pembelian
            $table->string('supplier')->nullable(); // Supplier
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drug_stocks');
    }
};
