<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('moed_plans', function (Blueprint $table) {
            $table->id();
            $table->string('festival_name');
            $table->date('starts_on')->nullable();
            $table->string('candles');
            $table->string('shul_name');
            $table->string('meal');
            $table->string('guests');
            $table->boolean('ready')->default(false);
            $table->text('plan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('moed_plans');
    }
};
