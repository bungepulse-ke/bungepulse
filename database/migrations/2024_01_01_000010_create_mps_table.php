<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mps', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('constituency')->index();
            $table->string('county')->index();
            $table->string('party')->index();
            $table->enum('seat_type', ['constituency', 'women_rep', 'nominated', 'special'])->default('constituency')->index();
            $table->unsignedSmallInteger('parliament_number')->default(13)->index();
            $table->enum('status', ['active', 'suspended', 'resigned', 'deceased', 'replaced'])->default('active')->index();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('education')->nullable();
            $table->text('professional_background')->nullable();
            $table->date('sworn_in_at')->nullable();
            $table->date('left_at')->nullable();
            $table->string('left_reason')->nullable();
            $table->string('external_id')->nullable()->unique();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['parliament_number', 'status']);
            $table->index(['county', 'party']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mps');
    }
};
