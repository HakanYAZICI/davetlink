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
        Schema::create('event_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('ip_hash');
            $table->string('user_agent')->nullable();
            $table->date('visit_date');
            $table->boolean('is_mobile')->default(false);
            $table->timestamps();

            // Composite index for uniqueness check
            $table->index(['event_id', 'visit_date', 'ip_hash']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_visits');
    }
};
