<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'report_type', 'generated_date', 'generated_by', 'file_path', 'period_start', 'period_end',
    ];

    protected function casts(): array
    {
        return [
            'generated_date' => 'date',
            'period_start' => 'date',
            'period_end' => 'date',
        ];
    }

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
