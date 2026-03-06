<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

final class Editorial extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'slug',
        'title',
        'summary',
        'body',
        'key_points',
        'parliament_number',
        'dimension',
        'trigger_type',
        'trigger_reference',
        'source_entities',
        'evidence_citations',
        'evidence_strength',
        'visibility',
        'status',
        'ai_model',
        'published_at',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'parliament_number' => 'integer',
            'key_points' => 'array',
            'source_entities' => 'array',
            'evidence_citations' => 'array',
            'published_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function isPublished(): bool
    {
        return $this->status === 'published' && $this->published_at !== null;
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'summary' => $this->summary,
            'body' => mb_substr($this->body, 0, 2000),
            'key_points' => is_array($this->key_points) ? implode(' ', $this->key_points) : '',
            'dimension' => $this->dimension,
            'evidence_strength' => $this->evidence_strength,
            'published_at' => $this->published_at?->toDateTimeString(),
        ];
    }

    public function searchableAs(): string
    {
        return 'editorials';
    }

    public function shouldBeSearchable(): bool
    {
        return $this->isPublished();
    }
}
