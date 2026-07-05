<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'client_id', 'event_name', 'event_type', 'event_date', 'start_time', 'end_time',
        'venue', 'pax_number', 'setup_type', 'special_requests', 'total_price', 'status', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'event_date'  => 'date',
            'total_price' => 'encrypted',
        ];
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function beos()
    {
        return $this->hasMany(Beo::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function changeRequests()
    {
        return $this->hasMany(EventChangeRequest::class);
    }

    // Total amount paid (Received + Verified only, not Pending)
    public function totalPaid(): float
    {
        return (float) $this->payments->whereIn('status', ['Received', 'Verified'])->sum('amount');
    }

    // Outstanding balance = total_price - total paid
    public function outstandingBalance(): float
    {
        if (!$this->total_price) return 0;
        return max(0, (float) $this->total_price - $this->totalPaid());
    }

    // Payment completion percentage
    public function paymentPercent(): int
    {
        if (!$this->total_price || $this->total_price <= 0) return 0;
        return (int) min(100, round(($this->totalPaid() / (float) $this->total_price) * 100));
    }

    // FR04: check for double-booking on same venue + overlapping time
    public static function hasConflict(string $venue, string $date, string $start, string $end, ?int $excludeId = null): bool
    {
        $query = self::where('venue', $venue)
            ->whereDate('event_date', $date)
            ->where('status', '!=', 'Cancelled')
            ->where(function ($q) use ($start, $end) {
                $q->where('start_time', '<', $end)
                  ->where('end_time', '>', $start);
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}
