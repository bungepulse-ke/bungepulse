<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('summary');
            $table->enum('severity', ['info', 'warning', 'critical'])->default('info')->index();
            $table->enum('alert_type', [
                'bill_update', 'motion_update', 'budget_anomaly', 'committee_update',
                'hansard_highlight', 'editorial_published', 'risk_assessment',
                'mp_activity', 'system',
            ])->index();
            $table->string('dimension')->nullable()->index();
            $table->nullableMorphs('alertable');
            $table->string('deep_link')->nullable();
            $table->unsignedSmallInteger('parliament_number')->default(13);
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['alert_type', 'severity']);
        });

        Schema::create('alert_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alert_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->unique(['alert_id', 'user_id']);
            $table->index(['user_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alert_user');
        Schema::dropIfExists('alerts');
    }
};
