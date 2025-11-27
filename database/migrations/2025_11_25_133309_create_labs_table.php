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
        Schema::create('labs', function (Blueprint $table) {
            $table->id();
            $table->string('lab_code')->unique()->comment('Kode lab');
            $table->string('lab_name')->comment('Nama laboratorium');
            $table->enum('lab_type', ['internal', 'external'])->comment('Jenis lab');
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('api_endpoint')->nullable()->comment('API endpoint untuk lab eksternal');
            $table->string('api_key')->nullable()->comment('API key untuk autentikasi');
            $table->json('api_config')->nullable()->comment('Konfigurasi API tambahan');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('lab_type');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('labs');
    }
};
