<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiTarget extends Model
{
    protected $fillable = ['month', 'revenue_target', 'event_target', 'updated_by'];
    protected function casts(): array { return ['revenue_target' => 'decimal:2']; }
}
