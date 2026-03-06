<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

final class AiAssessment extends Model
{
    protected $fillable = [
        'slug',
        'assessable_type',
        'assessable_id',
        'parliament_number',
        'assessment_type',
        'risk_level',
        'summary',
        'risk_factors',
        'key_findings',
        'affected_dimensions',
        'evidence_citations',
        'recommendations',
        'ai_model',
        'prompt_tokens',
        'completion_tokens',
        'processing_time_seconds',
        'visibility',
        'status',
        'version',
        'assessed_at',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'parliament_number' => 'integer',
            'risk_factors' => 'array',
            'key_findings' => 'array',
            'affected_dimensions' => 'array',
            'evidence_citations' => 'array',
            'recommendations' => 'array',
            'prompt_tokens' => 'integer',
            'completion_tokens' => 'integer',
            'processing_time_seconds' => 'decimal:3',
            'assessed_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function assessable(): MorphTo
    {
        return $this->morphTo();
    }

    public function isVisibleTo(User $user): bool
    {
        return match ($this->visibility) {
            'public' => true,
            'analyst' => $user->isAnalystTier(),
            'institution' => $user->isInstitutionTier(),
            default => false,
        };
    }
}
