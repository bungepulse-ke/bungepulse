<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class BudgetAnomaly extends Model
{
    protected $fillable = [
        'budget_id',
        'anomaly_type',
        'severity',
        'line_item',
        'description',
        'expected_value',
        'actual_value',
        'deviation_percent',
        'evidence',
        'is_flagged',
    ];

    protected function casts(): array
    {
        return [
            'expected_value' => 'decimal:2',
            'actual_value' => 'decimal:2',
            'deviation_percent' => 'decimal:2',
            'evidence' => 'array',
            'is_flagged' => 'boolean',
        ];
    }

    public function budget(): BelongsTo
    {
        return $this->belongsTo(Budget::class);
    }
}
