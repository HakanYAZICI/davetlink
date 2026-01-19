<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_settings', function (Blueprint $table) {
            $table->id();
            $table->enum('provider', ['resend', 'sender', 'failover'])->default('failover');
            $table->text('resend_api_key')->nullable();
            $table->text('sender_api_key')->nullable();
            $table->string('from_address')->default('noreply@bildirim.davetlink.tr');
            $table->string('from_name')->default('DavetLink');
            $table->boolean('backup_enabled')->default(true);
            $table->timestamps();
        });
        
        // Insert default settings
        DB::table('email_settings')->insert([
            'provider' => 'failover',
            'resend_api_key' => env('RESEND_API_KEY'),
            'sender_api_key' => env('SENDER_API_KEY'),
            'from_address' => 'noreply@bildirim.davetlink.tr',
            'from_name' => 'DavetLink',
            'backup_enabled' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('email_settings');
    }
};
