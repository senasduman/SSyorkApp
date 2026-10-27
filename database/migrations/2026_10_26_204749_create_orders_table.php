<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('artist_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('album_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->boolean('consent_fan_contact')->default(false);
            $table->unsignedInteger('subtotal_cents');
            $table->unsignedInteger('platform_fee_cents');
            $table->unsignedInteger('artist_earnings_cents');
            $table->string('currency', 3)->default('EUR');
            $table->string('status', 20)->default('paid');
            $table->string('license_key')->nullable();
            $table->text('license_notes')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['artist_id', 'paid_at']);
            $table->index(['user_id', 'paid_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
