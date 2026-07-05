<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Beo extends Model
{
    protected $table = 'beos';

    protected $fillable = [
        'event_id', 'beo_number', 'pdf_path', 'attachments', 'special_notes',
        'generated_date', 'distributed_date', 'distributed_by', 'distributed_departments',
    ];

    protected function casts(): array
    {
        return [
            'generated_date'         => 'datetime',
            'distributed_date'       => 'datetime',
            'distributed_departments' => 'array',
            'attachments'            => 'array',
        ];
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function distributor()
    {
        return $this->belongsTo(User::class, 'distributed_by');
    }

    public function readiness()
    {
        return $this->hasMany(DepartmentReadiness::class, 'beo_id');
    }

    public static function generateBeoNumber(): string
    {
        $year  = now()->year;
        $count = self::whereYear('created_at', $year)->count() + 1;
        return sprintf('BEO-%d-%03d', $year, $count);
    }
}
