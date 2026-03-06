<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('fiscal_year', 10)->index();
            $table->unsignedSmallInteger('parliament_number')->default(13)->index();
            $table->enum('type', ['national', 'supplementary', 'county_allocation', 'ministerial'])->index();
            $table->string('ministry')->nullable()->index();
            $table->decimal('total_allocation', 20, 2)->default(0);
            $table->decimal('recurrent_expenditure', 20, 2)->default(0);
            $table->decimal('development_expenditure', 20, 2)->default(0);
            $table->decimal('total_revenue_projected', 20, 2)->default(0);
            $table->decimal('deficit', 20, 2)->default(0);
            $table->json('line_items')->nullable();
            $table->json('dimensions')->nullable();
            $table->text('summary')->nullable();
            $table->enum('status', ['proposed', 'tabled', 'debated', 'approved', 'revised'])->default('proposed')->index();
            $table->date('tabled_at')->nullable();
            $table->date('approved_at')->nullable();
            $table->string('source_url')->nullable();
            $table->string('external_id')->nullable()->unique();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('budget_anomalies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_id')->constrained()->cascadeOnDelete();
            $table->string('anomaly_type')->index();
            $table->string('severity')->index();
            $table->string('line_item')->nullable();
            $table->text('description');
            $table->decimal('expected_value', 20, 2)->nullable();
            $table->decimal('actual_value', 20, 2)->nullable();
            $table->decimal('deviation_percent', 8, 2)->nullable();
            $table->json('evidence')->nullable();
            $table->boolean('is_flagged')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_anomalies');
        Schema::dropIfExists('budgets');
    }
};
