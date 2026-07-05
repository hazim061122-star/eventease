<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'event_id', 'payment_type', 'amount', 'status', 'reference_number',
        'received_date', 'due_date', 'reminder_sent_at', 'updated_by', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'encrypted',
            'received_date' => 'date',
            'due_date' => 'date',
            'reminder_sent_at' => 'datetime',
            'reference_number' => 'encrypted',
            'notes' => 'encrypted',
        ];
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
