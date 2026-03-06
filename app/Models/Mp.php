<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

final class Mp extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $table = 'mps';

    protected $fillable = [
        'slug',
        'name',
        'constituency',
        'county',
        'party',
        'seat_type',
        'parliament_number',
        'status',
        'date_of_birth',
        'gender',
        'phone',
        'email',
        'education',
        'professional_background',
        'sworn_in_at',
        'left_at',
        'left_reason',
        'external_id',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'sworn_in_at' => 'date',
            'left_at' => 'date',
            'parliament_number' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function committees(): BelongsToMany
    {
        return $this->belongsToMany(Committee::class, 'committee_mp')
            ->withPivot(['role', 'joined_at', 'left_at'])
            ->withTimestamps();
    }

    public function sponsoredBills(): HasMany
    {
        return $this->hasMany(Bill::class, 'sponsor_mp_id');
    }

    public function movedMotions(): HasMany
    {
        return $this->hasMany(Motion::class, 'mover_mp_id');
    }

    public function hansardEntries(): HasMany
    {
        return $this->hasMany(HansardEntry::class, 'speaker_mp_id');
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(MpAttendance::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(MpVote::class);
    }

    public function assessments(): MorphMany
    {
        return $this->morphMany(AiAssessment::class, 'assessable');
    }

    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', $this->name);
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_substr($part, 0, 1);
        }
        return mb_strtoupper($initials);
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'constituency' => $this->constituency,
            'county' => $this->county,
            'party' => $this->party,
            'seat_type' => $this->seat_type,
            'status' => $this->status,
        ];
    }

    public function searchableAs(): string
    {
        return 'mps';
    }
}
