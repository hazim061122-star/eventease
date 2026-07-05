<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Custom Notification model for EventEase in-app notifications.
 * Named AppNotification internally to avoid any confusion with Laravel's
 * built-in Illuminate\Notifications\Notification, but the table is still
 * 'notifications' and the class is App\Models\Notification as expected
 * by all controllers and foreign-key references.
 */
class Notification extends Model
{
    protected $table = 'notifications';

    protected $fillable = [
        'user_id', 'type', 'message', 'is_read', 'related_beo_id',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'message' => 'encrypted',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function relatedBeo()
    {
        return $this->belongsTo(Beo::class, 'related_beo_id');
    }
}
