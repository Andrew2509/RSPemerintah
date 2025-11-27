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
        Schema::table('medical_procedures', function (Blueprint $table) {
            $table->foreign('sterilization_record_id')
                ->references('id')
                ->on('sterilization_records')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medical_procedures', function (Blueprint $table) {
            $table->dropForeign(['sterilization_record_id']);
        });
    }
};
