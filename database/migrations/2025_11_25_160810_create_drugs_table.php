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
        Schema::create('drugs', function (Blueprint $table) {
            $table->id();
            $table->string('drug_code')->unique(); // Kode obat (misal: OB001)
            $table->string('name'); // Nama obat
            $table->string('generic_name')->nullable(); // Nama generik
            $table->text('description')->nullable();
            $table->string('manufacturer')->nullable(); // Pabrik
            $table->string('form')->nullable(); // Bentuk: tablet, kapsul, sirup, dll
            $table->string('strength')->nullable(); // Kekuatan: 500mg, 10ml, dll
            $table->string('unit')->default('tablet'); // Satuan: tablet, kapsul, botol, dll
            $table->decimal('price', 12, 2)->default(0); // Harga per unit
            $table->enum('status', ['available', 'out_of_stock', 'discontinued', 'restricted'])->default('available');
            $table->boolean('requires_prescription')->default(true); // Butuh resep
            $table->boolean('is_controlled')->default(false); // Obat terkontrol
            $table->boolean('is_compounding')->default(false); // Bisa diracik
            $table->text('contraindications')->nullable(); // Kontraindikasi
            $table->text('side_effects')->nullable(); // Efek samping
            $table->text('storage_conditions')->nullable(); // Kondisi penyimpanan
            $table->date('expiry_date')->nullable(); // Tanggal kadaluarsa (untuk batch)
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
        Schema::dropIfExists('drugs');
    }
};
