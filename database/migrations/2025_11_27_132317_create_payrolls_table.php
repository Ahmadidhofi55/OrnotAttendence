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
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('month');
            $table->integer('total_days_attended')->default(0);

            // SALARY COMPONENTS
            $table->decimal('basic_salary', 15, 2);
            $table->decimal('total_allowance', 15, 2);

            // DEDUCTIONS
            $table->decimal('bpjs_tk_employee', 15, 2)->default(0);
            $table->decimal('bpjs_kes_employee', 15, 2)->default(0);
            $table->decimal('pph21', 15, 2)->default(0);

            // TOTAL
            $table->decimal('net_salary', 15, 2);

            // META
            $table->boolean('is_paid')->default(false);
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
