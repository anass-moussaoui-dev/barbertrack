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

        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');             // e.g., Free, Pro, Premium
            $table->string('slug')->unique();
            $table->decimal('price_monthly', 8, 2)->default(0); // monthly price
            $table->decimal('price_yearly', 8, 2)->default(0); // monthly price
            $table->integer('barber_limit')->nullable();       // max barbers allowed
            $table->integer('client_limit')->nullable();      // max clients allowed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
