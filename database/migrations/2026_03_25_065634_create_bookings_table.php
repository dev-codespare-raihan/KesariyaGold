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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            // One-to-One Relationship
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->decimal('amount', 10, 2)->default(1000);
            $table->string('trnx_id')->nullable();
            $table->enum('status', ['reject','pending','active', 'upgraded', 'expired'])->default('active');
            $table->date('expires_at')->nullable(); // The 90-day deadline
            $table->string('upgraded_investment_id')->nullable();
            $table->string('payment_screenshot')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
