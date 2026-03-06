<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mp_attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mp_id')->constrained('mps')->cascadeOnDelete();
            $table->date('sitting_date')->index();
            $table->enum('house', ['national_assembly', 'senate'])->index();
            $table->enum('status', ['present', 'absent', 'excused'])->index();
            $table->unsignedSmallInteger('parliament_number')->default(13);
            $table->string('source_reference')->nullable();
            $table->timestamps();

            $table->unique(['mp_id', 'sitting_date', 'house']);
            $table->index(['sitting_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mp_attendance');
    }
};
