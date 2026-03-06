<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class MpAttendance extends Model
{
    protected $table = 'mp_attendance';

    protected $fillable = [
        'mp_id',
        'sitting_date',
        'house',
        'status',
        'parliament_number',
        'source_reference',
    ];

    protected function casts(): array
    {
        return [
            'sitting_date' => 'date',
            'parliament_number' => 'integer',
        ];
    }

    public function mp(): BelongsTo
    {
        return $this->belongsTo(Mp::class);
    }
}
