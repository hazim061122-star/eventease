<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepartmentReadiness extends Model
{
    protected $table = 'department_readiness';

    protected $fillable = [
        'beo_id', 'department', 'status', 'acknowledged_date', 'acknowledged_by', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'acknowledged_date' => 'datetime',
        ];
    }

    public function beo()
    {
        return $this->belongsTo(Beo::class, 'beo_id');
    }

    public function acknowledger()
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }
}
