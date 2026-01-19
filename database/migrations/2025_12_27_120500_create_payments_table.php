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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            
            // Polymorphic relation to Event or FlowerOrder
            $table->morphs('payable');
            
            // Payment details
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('TRY');
            $table->enum('payment_method', ['paytr', 'bank_transfer'])->default('paytr');
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            
            // PayTR specific data
            $table->string('merchant_oid')->nullable()->unique(); // PayTR order ID
            $table->string('transaction_id')->nullable(); // PayTR transaction ID
            $table->json('payment_data')->nullable(); // Full PayTR response
            
            // Additional metadata
            $table->string('user_ip')->nullable();
            $table->text('failure_reason')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('payment_status');
            $table->index('payment_method');
            $table->index('merchant_oid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
