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
        Schema::table('invitation_designs', function (Blueprint $table) {
            // New theme system fields
            $table->foreignId('theme_id')->nullable()->after('event_id')->constrained('themes')->onDelete('set null');
            
            // User color overrides (null = use theme defaults)
            $table->string('user_primary_color', 20)->nullable()->after('background_color');
            $table->string('user_secondary_color', 20)->nullable()->after('user_primary_color');
            $table->string('user_accent_color', 20)->nullable()->after('user_secondary_color');
            
            // Enabled sections as JSON
            $table->json('enabled_sections')->nullable()->after('components');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invitation_designs', function (Blueprint $table) {
            $table->dropForeign(['theme_id']);
            $table->dropColumn([
                'theme_id',
                'user_primary_color',
                'user_secondary_color', 
                'user_accent_color',
                'enabled_sections'
            ]);
        });
    }
};
