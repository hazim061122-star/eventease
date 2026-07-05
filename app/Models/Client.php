<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'user_id', 'client_name', 'contact_person', 'phone_number', 'email', 'address', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'client_name' => 'encrypted',
            'contact_person' => 'encrypted',
            'phone_number' => 'encrypted',
            'email' => 'encrypted',
            'address' => 'encrypted',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Client $client) {
            if ($client->isDirty('client_name')) $client->client_name_hash = self::lookupHash($client->client_name);
            if ($client->isDirty('email')) $client->email_hash = $client->email ? self::lookupHash($client->email) : null;
        });
    }

    public static function lookupHash(string $value): string
    {
        return hash('sha256', mb_strtolower(trim($value)));
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
