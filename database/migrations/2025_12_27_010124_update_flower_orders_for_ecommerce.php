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
        Schema::table('flower_orders', function (Blueprint $table) {
            $table->string('order_number', 50)->unique()->nullable()->after('id');
            $table->string('recipient_name')->nullable()->after('sender_name');
            $table->string('recipient_phone', 20)->nullable();
            $table->text('delivery_address')->nullable();
            $table->date('delivery_date')->nullable();
            $table->string('delivery_time', 50)->nullable();
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            $table->string('payment_method', 50)->nullable();
            $table->string('payment_transaction_id')->nullable();
            $table->json('payment_response')->nullable();
            $table->enum('order_status', ['pending', 'confirmed', 'preparing', 'shipped', 'delivered', 'cancelled'])->default('pending');
            $table->text('admin_notes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flower_orders', function (Blueprint $table) {
            $table->dropColumn([
                'order_number', 'recipient_name', 'recipient_phone', 
                'delivery_address', 'delivery_date', 'delivery_time',
                'total_amount', 'payment_status', 'payment_method',
                'payment_transaction_id', 'payment_response', 
                'order_status', 'admin_notes'
            ]);
        });
    }
};
