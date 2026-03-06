<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Committee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'slug',
        'name',
        'type',
        'house',
        'parliament_number',
        'mandate',
        'description',
        'chair_mp_name',
        'chair_mp_id',
        'vice_chair_mp_name',
        'vice_chair_mp_id',
        'status',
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

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Mp::class, 'committee_mp')
            ->withPivot(['role', 'joined_at', 'left_at'])
            ->withTimestamps();
    }

    public function chair(): BelongsTo
    {
        return $this->belongsTo(Mp::class, 'chair_mp_id');
    }

    public function viceChair(): BelongsTo
    {
        return $this->belongsTo(Mp::class, 'vice_chair_mp_id');
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }
}
