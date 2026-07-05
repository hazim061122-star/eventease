<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username', 'password', 'full_name', 'email', 'role', 'department', 'is_active',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Relationships
    public function eventsCreated()
    {
        return $this->hasMany(Event::class, 'created_by');
    }

    /**
     * In-app notifications (our custom model, not Laravel's notification system).
     * Using the full class name to avoid collision with Illuminate\Notifications\Notification
     * that is pulled in by the Notifiable trait.
     */
    public function appNotifications()
    {
        return $this->hasMany(\App\Models\Notification::class, 'user_id');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }

    public function client()
    {
        return $this->hasOne(Client::class);
    }

    // Role helpers
    public function isAdmin(): bool { return $this->role === 'Admin'; }
    public function isGM(): bool { return $this->role === 'GM'; }
    public function isSales(): bool { return $this->role === 'Sales'; }
    public function isOperations(): bool { return $this->role === 'Operations'; }
    public function isAccounts(): bool { return $this->role === 'Accounts'; }
    public function isCustomer(): bool { return $this->role === 'Customer'; }
}
