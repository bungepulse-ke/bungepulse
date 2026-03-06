<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Budget extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'slug',
        'title',
        'fiscal_year',
        'parliament_number',
        'type',
        'ministry',
        'total_allocation',
        'recurrent_expenditure',
        'development_expenditure',
        'total_revenue_projected',
        'deficit',
        'line_items',
        'dimensions',
        'summary',
        'status',
        'tabled_at',
        'approved_at',
        'source_url',
        'external_id',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'parliament_number' => 'integer',
            'total_allocation' => 'decimal:2',
            'recurrent_expenditure' => 'decimal:2',
            'development_expenditure' => 'decimal:2',
            'total_revenue_projected' => 'decimal:2',
            'deficit' => 'decimal:2',
            'line_items' => 'array',
            'dimensions' => 'array',
            'tabled_at' => 'date',
            'approved_at' => 'date',
            'metadata' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function anomalies(): HasMany
    {
        return $this->hasMany(BudgetAnomaly::class);
    }

    public function assessments(): MorphMany
    {
        return $this->morphMany(AiAssessment::class, 'assessable');
    }
}
