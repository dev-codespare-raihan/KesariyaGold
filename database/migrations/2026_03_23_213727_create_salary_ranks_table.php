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
        Schema::create('salary_ranks', function (Blueprint $table) {
            $table->id();
            $table->string('name'); 
            $table->decimal('target_volume', 16, 2); // Handles up to 100+ Crores safely
            $table->decimal('monthly_income', 10, 2);
            $table->integer('payout_duration_months')->default(12);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_ranks');
    }
};
