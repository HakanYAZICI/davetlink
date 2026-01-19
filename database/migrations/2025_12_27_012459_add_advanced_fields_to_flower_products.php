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
        Schema::table('flower_products', function (Blueprint $table) {
            if (!Schema::hasColumn('flower_products', 'brand')) {
                $table->string('brand')->nullable();
            }
            if (!Schema::hasColumn('flower_products', 'reference_price')) {
                $table->decimal('reference_price', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('flower_products', 'images')) {
                $table->json('images')->nullable();
            }
            if (!Schema::hasColumn('flower_products', 'sku')) {
                $table->string('sku', 100)->unique()->nullable();
            }
            if (!Schema::hasColumn('flower_products', 'stock_quantity')) {
                $table->integer('stock_quantity')->default(0);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flower_products', function (Blueprint $table) {
            $table->dropColumn(['brand', 'reference_price', 'images', 'sku', 'stock_quantity']);
        });
    }
};
