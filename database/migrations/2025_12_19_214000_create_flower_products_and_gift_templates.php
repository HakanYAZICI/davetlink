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
        // Flower products catalog
        Schema::create('flower_products', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // buket, sepet, celenk
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Gift templates catalog (for gift registry suggestions)
        Schema::create('gift_templates', function (Blueprint $table) {
            $table->id();
            $table->string('category'); // home, kitchen, decoration
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('suggested_price', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gift_templates');
        Schema::dropIfExists('flower_products');
    }
};
