<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

final class MpVote extends Model
{
    protected $fillable = [
        'mp_id',
        'voteable_type',
        'voteable_id',
        'vote_date',
        'vote',
        'parliament_number',
        'description',
        'source_reference',
    ];

    protected function casts(): array
    {
        return [
            'vote_date' => 'date',
            'parliament_number' => 'integer',
        ];
    }

    public function mp(): BelongsTo
    {
        return $this->belongsTo(Mp::class);
    }

    public function voteable(): MorphTo
    {
        return $this->morphTo();
    }
}
