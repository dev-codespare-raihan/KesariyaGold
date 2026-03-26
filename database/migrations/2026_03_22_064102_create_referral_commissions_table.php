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
        Schema::create('referral_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('from_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('investment_id')->constrained('investments')->cascadeOnDelete();
            $table->unsignedTinyInteger('level');
            $table->decimal('percentage', 5, 2);
            $table->decimal('total_amount', 14, 2);
            $table->decimal('daily_amount', 14, 6);
            $table->decimal('paid_amount', 14, 2)->default(0); // NEW: Track what has been paid
            $table->date('start_date');
            $table->date('end_date');
            $table->date('last_paid_at')->nullable(); // NEW: Prevent double payouts
            $table->enum('status', ['stop', 'active', 'completed'])->default('active');
            $table->timestamps();
            $table->index('status');
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referral_commissions');
    }
};
