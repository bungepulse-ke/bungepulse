<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('editorials', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('summary');
            $table->longText('body');
            $table->json('key_points')->nullable();
            $table->unsignedSmallInteger('parliament_number')->default(13)->index();
            $table->string('dimension')->nullable()->index();
            $table->enum('trigger_type', [
                'anomaly', 'transition', 'pattern', 'milestone', 'scheduled',
            ])->index();
            $table->string('trigger_reference')->nullable();
            $table->json('source_entities')->nullable();
            $table->json('evidence_citations')->nullable();
            $table->enum('evidence_strength', ['strong', 'moderate', 'developing'])->default('moderate')->index();
            $table->enum('visibility', ['public', 'analyst', 'institution'])->default('public')->index();
            $table->enum('status', ['draft', 'review', 'published', 'archived'])->default('draft')->index();
            $table->string('ai_model')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('editorials');
    }
};
