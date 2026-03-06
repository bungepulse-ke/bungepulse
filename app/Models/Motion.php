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

final class Motion extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'slug',
        'motion_number',
        'title',
        'summary',
        'full_text',
        'parliament_number',
        'mover_name',
        'mover_mp_id',
        'seconder_name',
        'seconder_mp_id',
        'status',
        'category',
        'dimensions',
        'moved_at',
        'debated_at',
        'resolved_at',
        'votes_for',
        'votes_against',
        'abstentions',
        'source_url',
        'external_id',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'parliament_number' => 'integer',
            'dimensions' => 'array',
            'moved_at' => 'date',
            'debated_at' => 'date',
            'resolved_at' => 'date',
            'votes_for' => 'integer',
            'votes_against' => 'integer',
            'abstentions' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function mover(): BelongsTo
    {
        return $this->belongsTo(Mp::class, 'mover_mp_id');
    }

    public function seconder(): BelongsTo
    {
        return $this->belongsTo(Mp::class, 'seconder_mp_id');
    }

    public function hansardEntries(): HasMany
    {
        return $this->hasMany(HansardEntry::class, 'related_motion_id');
    }

    public function assessments(): MorphMany
    {
        return $this->morphMany(AiAssessment::class, 'assessable');
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'motion_number' => $this->motion_number,
            'summary' => $this->summary ? mb_substr($this->summary, 0, 500) : null,
            'mover_name' => $this->mover_name,
            'status' => $this->status,
            'category' => $this->category,
            'parliament_number' => $this->parliament_number,
        ];
    }

    public function searchableAs(): string
    {
        return 'motions';
    }
}
