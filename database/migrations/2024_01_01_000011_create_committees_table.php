<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('committees', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->enum('type', ['departmental', 'select', 'joint', 'special'])->index();
            $table->enum('house', ['national_assembly', 'senate', 'joint'])->index();
            $table->unsignedSmallInteger('parliament_number')->default(13)->index();
            $table->text('mandate')->nullable();
            $table->text('description')->nullable();
            $table->string('chair_mp_name')->nullable();
            $table->unsignedBigInteger('chair_mp_id')->nullable();
            $table->string('vice_chair_mp_name')->nullable();
            $table->unsignedBigInteger('vice_chair_mp_id')->nullable();
            $table->enum('status', ['active', 'dissolved', 'reconstituted'])->default('active');
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('chair_mp_id')->references('id')->on('mps')->nullOnDelete();
            $table->foreign('vice_chair_mp_id')->references('id')->on('mps')->nullOnDelete();
        });

        Schema::create('committee_mp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('committee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mp_id')->constrained('mps')->cascadeOnDelete();
            $table->enum('role', ['member', 'chair', 'vice_chair'])->default('member');
            $table->date('joined_at')->nullable();
            $table->date('left_at')->nullable();
            $table->timestamps();

            $table->unique(['committee_id', 'mp_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('committee_mp');
        Schema::dropIfExists('committees');
    }
};
