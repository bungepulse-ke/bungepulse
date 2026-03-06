<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('motions', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('motion_number')->nullable()->unique();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->longText('full_text')->nullable();
            $table->unsignedSmallInteger('parliament_number')->default(13)->index();
            $table->string('mover_name')->nullable();
            $table->unsignedBigInteger('mover_mp_id')->nullable();
            $table->string('seconder_name')->nullable();
            $table->unsignedBigInteger('seconder_mp_id')->nullable();
            $table->enum('status', [
                'notice_given', 'moved', 'debated', 'adopted', 'rejected', 'withdrawn', 'amended',
            ])->default('notice_given')->index();
            $table->string('category')->nullable()->index();
            $table->json('dimensions')->nullable();
            $table->date('moved_at')->nullable()->index();
            $table->date('debated_at')->nullable();
            $table->date('resolved_at')->nullable();
            $table->unsignedInteger('votes_for')->nullable();
            $table->unsignedInteger('votes_against')->nullable();
            $table->unsignedInteger('abstentions')->nullable();
            $table->string('source_url')->nullable();
            $table->string('external_id')->nullable()->unique();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('mover_mp_id')->references('id')->on('mps')->nullOnDelete();
            $table->foreign('seconder_mp_id')->references('id')->on('mps')->nullOnDelete();
            $table->index(['parliament_number', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motions');
    }
};
