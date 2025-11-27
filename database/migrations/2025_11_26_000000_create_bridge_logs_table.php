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
        // if (Schema::hasTable('bridge_logs')) {
        //     return;
        // }

        Schema::create('bridge_logs', function (Blueprint $table): void {
            $table->id();
            $table->string('service_name', 64);
            $table->string('method', 10);
            $table->string('url', 2048);
            $table->text('request_data')->nullable();
            $table->integer('status_code')->default(0);
            $table->longText('response')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bridge_logs');
    }
};

