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
        Schema::create('salary_transactions', function (Blueprint $table) {
            $table->id();
            // Foreign Keys linking to the user and their specific historical salary contract
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_salary_id')->constrained('user_salaries')->cascadeOnDelete();
            
            // Transaction Details
            $table->string('tnx_id', 100)->unique();
            $table->decimal('amount', 14, 2); // 14,2 matches your salary_wallets capacity
            $table->string('description');
            $table->enum('status', ['pending', 'completed', 'failed'])->default('completed');
            
            $table->timestamps();

            // Indexing for faster queries when loading user transaction history
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_transactions');
    }
};
