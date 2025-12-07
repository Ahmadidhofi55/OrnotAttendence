<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('holiday_date')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index('holiday_date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('holidays');
    }
};
