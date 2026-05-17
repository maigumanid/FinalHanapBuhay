<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'warning_count',
        'suspended_until',
        'ban_reason',
        'moderation_note',
        'messaging_muted',
        'booking_restricted',
        'profile_photo',
        'phone',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'  => 'datetime',
            'suspended_until'    => 'datetime',
            'messaging_muted'    => 'boolean',
            'booking_restricted' => 'boolean',
            'password'           => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isWorker(): bool
    {
        return $this->role === 'worker';
    }

    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isEffectivelySuspended(): bool
    {
        if ($this->status !== 'suspended') return false;
        // null suspended_until = permanent
        return $this->suspended_until === null || now()->lt($this->suspended_until);
    }

    public function suspensionLabel(): string
    {
        if ($this->suspended_until === null) return 'Permanently banned';
        return 'Suspended until ' . $this->suspended_until->format('M j, Y g:i a');
    }

    public function workerProfile(): HasOne
    {
        return $this->hasOne(WorkerProfile::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'worker_id');
    }

    public function bookingsAsClient(): HasMany
    {
        return $this->hasMany(Booking::class, 'client_id');
    }

    public function bookingsAsWorker(): HasMany
    {
        return $this->hasMany(Booking::class, 'worker_id');
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function reviewsGiven(): HasMany
    {
        return $this->hasMany(Review::class, 'client_id');
    }

    public function reviewsReceived(): HasMany
    {
        return $this->hasMany(Review::class, 'worker_id');
    }

    public function workerApproval(): HasOne
    {
        return $this->hasOne(WorkerApproval::class, 'worker_id');
    }

    public function calendarTasks(): HasMany
    {
        return $this->hasMany(CalendarTask::class);
    }
}
