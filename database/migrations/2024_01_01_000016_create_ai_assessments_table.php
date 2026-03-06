<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_assessments', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->morphs('assessable');
            $table->unsignedSmallInteger('parliament_number')->default(13)->index();
            $table->enum('assessment_type', [
                'bill_risk', 'motion_risk', 'budget_risk', 'hansard_summary',
            ])->index();
            $table->enum('risk_level', ['low', 'medium', 'high', 'critical'])->nullable()->index();
            $table->text('summary');
            $table->json('risk_factors')->nullable();
            $table->json('key_findings')->nullable();
            $table->json('affected_dimensions')->nullable();
            $table->json('evidence_citations')->nullable();
            $table->json('recommendations')->nullable();
            $table->string('ai_model')->nullable();
            $table->unsignedInteger('prompt_tokens')->nullable();
            $table->unsignedInteger('completion_tokens')->nullable();
            $table->decimal('processing_time_seconds', 8, 3)->nullable();
            $table->enum('visibility', ['public', 'analyst', 'institution'])->default('analyst')->index();
            $table->enum('status', ['pending', 'completed', 'failed', 'superseded'])->default('pending')->index();
            $table->string('version', 10)->default('1.0');
            $table->timestamp('assessed_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['assessable_type', 'assessable_id', 'status']);
            $table->index(['assessment_type', 'risk_level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_assessments');
    }
};
