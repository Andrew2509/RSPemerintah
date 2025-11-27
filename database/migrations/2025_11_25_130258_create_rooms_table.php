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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_number')->unique()->comment('Nomor ruangan');
            $table->string('room_name')->comment('Nama ruangan');
            $table->enum('room_type', [
                'isolation',
                'icu',
                'nicu',
                'hd',
                'surgery_elective',
                'surgery_emergency',
                'ward',
                'outpatient'
            ])->comment('Jenis ruangan');
            $table->enum('isolation_type', ['airborne', 'droplet', 'contact', 'none'])->default('none')->comment('Jenis isolasi');
            $table->boolean('has_negative_pressure')->default(false)->comment('Ruang tekanan negatif');
            $table->boolean('has_positive_pressure')->default(false)->comment('Ruang tekanan positif');
            $table->integer('total_beds')->default(0)->comment('Total tempat tidur');
            $table->integer('available_beds')->default(0)->comment('Tempat tidur tersedia');
            $table->decimal('daily_rate', 15, 2)->default(0)->comment('Tarif harian');
            $table->enum('status', ['active', 'maintenance', 'closed'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('room_type');
            $table->index('isolation_type');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
