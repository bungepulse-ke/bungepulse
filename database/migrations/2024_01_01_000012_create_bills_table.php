<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('bill_number')->unique();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->longText('full_text')->nullable();
            $table->unsignedSmallInteger('parliament_number')->default(13)->index();
            $table->enum('sponsor_type', ['government', 'private_member', 'committee'])->index();
            $table->string('sponsor_name')->nullable();
            $table->unsignedBigInteger('sponsor_mp_id')->nullable();
            $table->unsignedBigInteger('committee_id')->nullable();
            $table->enum('status', [
                'published', 'first_reading', 'second_reading', 'committee_stage',
                'report_stage', 'third_reading', 'passed', 'rejected', 'withdrawn',
                'assented', 'referred',
            ])->default('published')->index();
            $table->string('category')->nullable()->index();
            $table->json('dimensions')->nullable();
            $table->date('introduced_at')->nullable()->index();
            $table->date('first_reading_at')->nullable();
            $table->date('second_reading_at')->nullable();
            $table->date('committee_stage_at')->nullable();
            $table->date('third_reading_at')->nullable();
            $table->date('passed_at')->nullable();
            $table->date('assented_at')->nullable();
            $table->string('gazette_notice')->nullable();
            $table->string('source_url')->nullable();
            $table->string('external_id')->nullable()->unique();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('sponsor_mp_id')->references('id')->on('mps')->nullOnDelete();
            $table->foreign('committee_id')->references('id')->on('committees')->nullOnDelete();
            $table->index(['parliament_number', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
