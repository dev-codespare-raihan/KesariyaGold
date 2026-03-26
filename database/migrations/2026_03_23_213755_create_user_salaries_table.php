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
        Schema::create('user_salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('salary_rank_id')->constrained('salary_ranks');
            
            $table->integer('months_paid')->default(0);
            $table->date('next_payout_date')->nullable();
            
            // active = currently paying, completed = 12 months done, upgraded = superseded by higher rank
            $table->enum('status', ['active', 'completed', 'upgraded'])->default('active');
            $table->timestamps();
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_salaries');
    }
};
