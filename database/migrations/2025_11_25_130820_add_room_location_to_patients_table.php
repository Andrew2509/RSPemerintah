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
        Schema::table('patients', function (Blueprint $table) {
            $table->foreignId('current_room_id')->nullable()->after('assigned_nurse_id')->constrained('rooms')->onDelete('set null')->comment('Ruangan saat ini');
            $table->foreignId('current_bed_id')->nullable()->after('current_room_id')->constrained('beds')->onDelete('set null')->comment('Tempat tidur saat ini');
            $table->datetime('admitted_at')->nullable()->after('current_bed_id')->comment('Waktu masuk ruangan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropForeign(['current_bed_id']);
            $table->dropForeign(['current_room_id']);
            $table->dropColumn(['current_room_id', 'current_bed_id', 'admitted_at']);
        });
    }
};
