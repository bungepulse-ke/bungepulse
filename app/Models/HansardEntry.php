<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

final class HansardEntry extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'slug',
        'title',
        'sitting_date',
        'parliament_number',
        'house',
        'entry_type',
        'speaker_name',
        'speaker_mp_id',
        'content',
        'ai_summary',
        'ai_key_points',
        'dimensions',
        'related_bill_number',
        'related_motion_number',
        'related_bill_id',
        'related_motion_id',
        'source_url',
        'external_id',
        'page_number',
        'order_in_sitting',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'sitting_date' => 'date',
            'parliament_number' => 'integer',
            'ai_key_points' => 'array',
            'dimensions' => 'array',
            'page_number' => 'integer',
            'order_in_sitting' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function speaker(): BelongsTo
    {
        return $this->belongsTo(Mp::class, 'speaker_mp_id');
    }

    public function relatedBill(): BelongsTo
    {
        return $this->belongsTo(Bill::class, 'related_bill_id');
    }

    public function relatedMotion(): BelongsTo
    {
        return $this->belongsTo(Motion::class, 'related_motion_id');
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
            'content' => mb_substr($this->content, 0, 1000),
            'speaker_name' => $this->speaker_name,
            'entry_type' => $this->entry_type,
            'sitting_date' => $this->sitting_date?->toDateString(),
            'parliament_number' => $this->parliament_number,
        ];
    }

    public function searchableAs(): string
    {
        return 'hansard_entries';
    }
}
