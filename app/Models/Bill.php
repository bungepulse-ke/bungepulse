<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

final class Bill extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'slug',
        'bill_number',
        'title',
        'summary',
        'full_text',
        'parliament_number',
        'sponsor_type',
        'sponsor_name',
        'sponsor_mp_id',
        'committee_id',
        'status',
        'category',
        'dimensions',
        'introduced_at',
        'first_reading_at',
        'second_reading_at',
        'committee_stage_at',
        'third_reading_at',
        'passed_at',
        'assented_at',
        'gazette_notice',
        'source_url',
        'external_id',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'parliament_number' => 'integer',
            'dimensions' => 'array',
            'introduced_at' => 'date',
            'first_reading_at' => 'date',
            'second_reading_at' => 'date',
            'committee_stage_at' => 'date',
            'third_reading_at' => 'date',
            'passed_at' => 'date',
            'assented_at' => 'date',
            'metadata' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function sponsor(): BelongsTo
    {
        return $this->belongsTo(Mp::class, 'sponsor_mp_id');
    }

    public function committee(): BelongsTo
    {
        return $this->belongsTo(Committee::class);
    }

    public function hansardEntries(): HasMany
    {
        return $this->hasMany(HansardEntry::class, 'related_bill_id');
    }

    public function assessments(): MorphMany
    {
        return $this->morphMany(AiAssessment::class, 'assessable');
    }

    public function latestAssessment(): MorphMany
    {
        return $this->assessments()
            ->where('status', 'completed')
            ->latest('assessed_at')
            ->limit(1);
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'bill_number' => $this->bill_number,
            'summary' => $this->summary ? mb_substr($this->summary, 0, 500) : null,
            'sponsor_name' => $this->sponsor_name,
            'status' => $this->status,
            'category' => $this->category,
            'sponsor_type' => $this->sponsor_type,
            'parliament_number' => $this->parliament_number,
        ];
    }

    public function searchableAs(): string
    {
        return 'bills';
    }
}
