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
        Schema::create('payroll_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->string('period'); // YYYY-MM
            $table->integer('attendance_days')->default(0);
            $table->integer('direct_actions')->default(0);
            $table->integer('assist_actions')->default(0);
            $table->integer('department_shifts')->default(0);
            $table->integer('bpjs_claims')->default(0);
            $table->decimal('attendance_amount', 10, 2)->default(0);
            $table->decimal('direct_amount', 10, 2)->default(0);
            $table->decimal('assist_amount', 10, 2)->default(0);
            $table->decimal('department_bonus', 10, 2)->default(0);
            $table->decimal('bpjs_bonus', 10, 2)->default(0);
            $table->decimal('total_compensation', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['staff_id', 'period']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_entries');
    }
};
