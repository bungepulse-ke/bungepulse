<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hansard_entries', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->date('sitting_date')->index();
            $table->unsignedSmallInteger('parliament_number')->default(13)->index();
            $table->enum('house', ['national_assembly', 'senate'])->index();
            $table->enum('entry_type', [
                'speech', 'question', 'answer', 'point_of_order', 'procedural',
                'ministerial_statement', 'debate', 'ruling', 'petition',
            ])->index();
            $table->string('speaker_name')->nullable();
            $table->unsignedBigInteger('speaker_mp_id')->nullable();
            $table->longText('content');
            $table->text('ai_summary')->nullable();
            $table->json('ai_key_points')->nullable();
            $table->json('dimensions')->nullable();
            $table->string('related_bill_number')->nullable();
            $table->string('related_motion_number')->nullable();
            $table->unsignedBigInteger('related_bill_id')->nullable();
            $table->unsignedBigInteger('related_motion_id')->nullable();
            $table->string('source_url')->nullable();
            $table->string('external_id')->nullable()->unique();
            $table->unsignedInteger('page_number')->nullable();
            $table->unsignedInteger('order_in_sitting')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('speaker_mp_id')->references('id')->on('mps')->nullOnDelete();
            $table->foreign('related_bill_id')->references('id')->on('bills')->nullOnDelete();
            $table->foreign('related_motion_id')->references('id')->on('motions')->nullOnDelete();
            $table->index(['sitting_date', 'house']);
            $table->index(['parliament_number', 'entry_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hansard_entries');
    }
};
