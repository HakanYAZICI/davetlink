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
        Schema::create('plan_features', function (Blueprint $table) {
            $table->id();
            $table->string('plan_slug'); // temel, premium, ozel-tasarim
            $table->string('feature_key'); // gallery, analytics, custom_domain, etc.
            $table->boolean('enabled')->default(false);
            $table->json('config')->nullable(); // {"max_events": 1, "max_guests": null}
            $table->timestamps();
            
            $table->unique(['plan_slug', 'feature_key']);
            $table->index('plan_slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_features');
    }
};
