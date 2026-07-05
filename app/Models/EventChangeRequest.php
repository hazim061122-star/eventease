<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventChangeRequest extends Model
{
    protected $fillable = ['event_id', 'requested_by', 'subject', 'details', 'status', 'staff_response', 'resolved_by', 'resolved_at'];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
            'subject' => 'encrypted',
            'details' => 'encrypted',
            'staff_response' => 'encrypted',
        ];
    }

    public function event() { return $this->belongsTo(Event::class); }
    public function requester() { return $this->belongsTo(User::class, 'requested_by'); }
    public function resolver() { return $this->belongsTo(User::class, 'resolved_by'); }
}
