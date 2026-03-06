<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

final class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'plan',
        'plan_code',
        'billing_cycle',
        'plan_expires_at',
        'paystack_customer_code',
        'paystack_subscription_code',
        'locale',
        'telegram_chat_id',
        'whatsapp_number',
        'alert_email',
        'alert_whatsapp',
        'alert_telegram',
        'alert_sms',
        'alert_web',
        'watched_dimensions',
        'watched_committees',
        'watched_mp_ids',
        'institution_name',
        'institution_domain',
        'institution_seat_count',
        'institution_parent_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'plan_expires_at' => 'datetime',
            'password' => 'hashed',
            'alert_email' => 'boolean',
            'alert_whatsapp' => 'boolean',
            'alert_telegram' => 'boolean',
            'alert_sms' => 'boolean',
            'alert_web' => 'boolean',
            'watched_dimensions' => 'array',
            'watched_committees' => 'array',
            'watched_mp_ids' => 'array',
            'institution_seat_count' => 'integer',
        ];
    }

    public function alerts(): BelongsToMany
    {
        return $this->belongsToMany(Alert::class)
            ->withPivot(['is_read', 'read_at'])
            ->withTimestamps();
    }

    public function notificationLogs(): HasMany
    {
        return $this->hasMany(NotificationLog::class);
    }

    public function securityEvents(): HasMany
    {
        return $this->hasMany(SecurityEvent::class);
    }

    public function chatSessions(): HasMany
    {
        return $this->hasMany(ChatSession::class);
    }

    public function institutionParent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'institution_parent_id');
    }

    public function institutionMembers(): HasMany
    {
        return $this->hasMany(self::class, 'institution_parent_id');
    }

    public function isPublicTier(): bool
    {
        return $this->plan === 'public';
    }

    public function isAnalystTier(): bool
    {
        return in_array($this->plan, ['analyst', 'institution'], true);
    }

    public function isInstitutionTier(): bool
    {
        return $this->plan === 'institution';
    }

    public function hasActivePlan(): bool
    {
        if ($this->plan === 'public') {
            return true;
        }

        return $this->plan_expires_at !== null && $this->plan_expires_at->isFuture();
    }

    public function getEnabledAlertChannels(): array
    {
        $channels = [];
        if ($this->alert_web) $channels[] = 'web';
        if ($this->alert_email) $channels[] = 'email';
        if ($this->alert_whatsapp && $this->whatsapp_number) $channels[] = 'whatsapp';
        if ($this->alert_telegram && $this->telegram_chat_id) $channels[] = 'telegram';
        if ($this->alert_sms && $this->phone) $channels[] = 'sms';
        return $channels;
    }
}
