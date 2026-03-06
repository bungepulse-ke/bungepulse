<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

final class Alert extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'summary',
        'severity',
        'alert_type',
        'dimension',
        'alertable_type',
        'alertable_id',
        'deep_link',
        'parliament_number',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'parliament_number' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function alertable(): MorphTo
    {
        return $this->morphTo();
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot(['is_read', 'read_at'])
            ->withTimestamps();
    }

    public function getDeepLinkAttribute(): string
    {
        $value = $this->attributes['deep_link'] ?? null;
        if ($value) {
            return $value;
        }

        return match ($this->alert_type) {
            'bill_update' => '/bills',
            'motion_update' => '/motions',
            'budget_anomaly' => '/budgets',
            'committee_update' => '/committees',
            'hansard_highlight' => '/hansard',
            'editorial_published' => '/editorials',
            'risk_assessment' => '/assessments',
            'mp_activity' => '/mps',
            default => '/alerts',
        };
    }
}
