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
        // Theme Categories (Botanical, Elegant, Modern, etc.)
        Schema::create('theme_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('icon')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Themes
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('theme_categories')->onDelete('cascade');
            $table->string('slug')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('preview_image')->nullable();
            $table->json('default_colors')->nullable(); // {primary, secondary, accent, background}
            $table->json('layout_config')->nullable();  // Section order, hero style, etc.
            $table->text('css_template')->nullable();   // CSS with var() placeholders
            $table->boolean('is_premium')->default(false);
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
        Schema::dropIfExists('themes');
        Schema::dropIfExists('theme_categories');
    }
};
