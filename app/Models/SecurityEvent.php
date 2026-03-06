<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class SecurityEvent extends Model
{
    protected $fillable = [
        'event_type',
        'severity',
        'source',
        'user_id',
        'ip_address',
        'description',
        'context',
        'workflow_name',
        'workflow_execution_id',
        'is_resolved',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'context' => 'array',
            'is_resolved' => 'boolean',
            'resolved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
