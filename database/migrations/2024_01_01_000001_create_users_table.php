<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone')->nullable()->index();
            $table->enum('plan', ['public', 'analyst', 'institution'])->default('public')->index();
            $table->string('plan_code')->nullable();
            $table->enum('billing_cycle', ['monthly', 'yearly'])->nullable();
            $table->timestamp('plan_expires_at')->nullable();
            $table->string('paystack_customer_code')->nullable()->unique();
            $table->string('paystack_subscription_code')->nullable()->unique();
            $table->string('locale', 5)->default('en');
            $table->string('telegram_chat_id')->nullable()->unique();
            $table->string('whatsapp_number')->nullable();
            $table->boolean('alert_email')->default(true);
            $table->boolean('alert_whatsapp')->default(false);
            $table->boolean('alert_telegram')->default(false);
            $table->boolean('alert_sms')->default(false);
            $table->boolean('alert_web')->default(true);
            $table->json('watched_dimensions')->nullable();
            $table->json('watched_committees')->nullable();
            $table->json('watched_mp_ids')->nullable();
            $table->string('institution_name')->nullable();
            $table->string('institution_domain')->nullable();
            $table->unsignedSmallInteger('institution_seat_count')->default(1);
            $table->unsignedBigInteger('institution_parent_id')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('institution_parent_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['plan', 'plan_expires_at']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
