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
        Schema::create('invitation_designs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            
            // Theme settings
            $table->string('theme')->default('modern'); // modern, classic, minimal, romantic, elegant, bohemian
            
            // Color settings
            $table->string('primary_color')->default('#f43f5e');
            $table->string('secondary_color')->default('#ec4899');
            $table->string('background_color')->default('#fdf2f8');
            $table->string('text_color')->default('#1f2937');
            
            // Typography
            $table->string('font_family')->default('Inter');
            $table->string('heading_font')->nullable();
            
            // Components - JSON array of enabled components
            $table->json('components')->nullable();
            
            // Layout settings
            $table->string('layout')->default('standard'); // standard, split, fullwidth
            
            // Media
            $table->string('hero_image')->nullable();
            $table->json('gallery_images')->nullable();
            $table->string('background_music')->nullable();
            
            // Custom CSS (for advanced users)
            $table->text('custom_css')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitation_designs');
    }
};
