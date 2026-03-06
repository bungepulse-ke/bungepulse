<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mp_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mp_id')->constrained('mps')->cascadeOnDelete();
            $table->nullableMorphs('voteable');
            $table->date('vote_date')->index();
            $table->enum('vote', ['yes', 'no', 'abstain'])->index();
            $table->unsignedSmallInteger('parliament_number')->default(13);
            $table->string('description')->nullable();
            $table->string('source_reference')->nullable();
            $table->timestamps();

            $table->index(['mp_id', 'vote_date']);
            $table->index(['voteable_type', 'voteable_id', 'vote']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mp_votes');
    }
};
